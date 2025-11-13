<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Create a new project request
     */
    public function createProject(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'client') {
            return api()->fail()->build('Only clients can create projects', 403);
        }

        // Validate the request
        $validatedData = $request->validate([
            'project_type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'budget_range' => 'required|string',
            'timeline' => 'required|string',
            'deadline_date' => 'nullable|date|after:today',
            'priority' => 'required|in:low,normal,high,urgent',
            'local_preferred' => 'boolean',
            'experienced_only' => 'boolean',
            'portfolio_required' => 'boolean',
            'reviews_required' => 'boolean',
            'specific_artisan_id' => 'nullable|exists:users,id',
            'communication_method' => 'required|in:platform,email,phone',
            'terms_agreed' => 'required|boolean|accepted',
            'images.*' => 'nullable|image|max:5120' // 5MB max per image
        ]);

        try {
            // Create the project
            $project = Project::create([
                'client_id' => $user->id,
                'title' => $validatedData['title'],
                'description' => $validatedData['description'],
                'project_type' => $validatedData['project_type'],
                'budget_range' => $validatedData['budget_range'],
                'timeline' => $validatedData['timeline'],
                'deadline_date' => $validatedData['deadline_date'] ?? null,
                'priority' => $validatedData['priority'],
                'city' => $validatedData['city'],
                'state' => $validatedData['state'],
                'country' => $validatedData['country'],
                'local_preferred' => $validatedData['local_preferred'] ?? false,
                'experienced_only' => $validatedData['experienced_only'] ?? false,
                'portfolio_required' => $validatedData['portfolio_required'] ?? false,
                'reviews_required' => $validatedData['reviews_required'] ?? false,
                'specific_artisan_id' => $validatedData['specific_artisan_id'] ?? null,
                'communication_method' => $validatedData['communication_method'],
                'status' => 'open',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                $uploadedImages = [];
                foreach ($request->file('images') as $index => $image) {
                    if ($index >= 5) break; // Max 5 images
                    
                    $path = $image->store('projects/' . $project->id, 'public');
                    $uploadedImages[] = [
                        'path' => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'size' => $image->getSize()
                    ];
                }
                
                $project->update([
                    'reference_images' => json_encode($uploadedImages)
                ]);
            }

            // Log the project creation
            \Log::info('New project created', [
                'project_id' => $project->id,
                'client_id' => $user->id,
                'client_name' => $user->full_name,
                'project_type' => $validatedData['project_type'],
                'budget_range' => $validatedData['budget_range'],
                'timeline' => $validatedData['timeline'],
                'location' => $validatedData['city'] . ', ' . $validatedData['state']
            ]);

            // TODO: Send notifications to matching artisans
            $this->notifyMatchingArtisans($project);

            return api()->data('project', $project)->build();
            
        } catch (\Exception $e) {
            \Log::error('Error creating project', [
                'error' => $e->getMessage(),
                'client_id' => $user->id
            ]);
            
            return api()->fail()->build('Failed to create project. Please try again.', 500);
        }
    }

    /**
     * Get client's projects
     */
    public function getClientProjects(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role !== 'client') {
            return api()->fail()->build('Unauthorized', 403);
        }

        $projects = Project::where('client_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return api()->data('projects', $projects)->build();
    }

    /**
     * Get a specific project with full details
     */
    public function getProject(Request $request, $id)
    {
        $user = auth()->user();
        $project = Project::with([
            'client:id,name,last_name,email'
        ])->findOrFail($id);

        // Check permissions
        if ($user->role === 'client' && $project->client_id !== $user->id) {
            return api()->fail()->build('Unauthorized', 403);
        }

        return api()->data('project', $project)->build();
    }

    /**
     * Find matching artisans and send notifications (placeholder)
     */
    private function notifyMatchingArtisans(Project $project)
    {
        // This would implement matching logic based on:
        // - Location preferences
        // - Skill categories
        // - Experience level
        // - Portfolio requirements
        // - Review requirements
        
        // For now, just log that notifications would be sent
        \Log::info('Project notifications would be sent', [
            'project_id' => $project->id,
            'matching_criteria' => [
                'local_preferred' => $project->local_preferred,
                'experienced_only' => $project->experienced_only,
                'portfolio_required' => $project->portfolio_required,
                'reviews_required' => $project->reviews_required,
                'project_type' => $project->project_type,
                'location' => $project->city . ', ' . $project->state
            ]
        ]);
        
        // TODO: Implement actual artisan matching and notification logic
    }

    /**
     * Update project status
     */
    public function updateProjectStatus(Request $request, $id)
    {
        $user = auth()->user();
        $project = Project::findOrFail($id);

        // Only project owner can update status
        if ($user->role === 'client' && $project->client_id !== $user->id) {
            return api()->fail()->build('Unauthorized', 403);
        }

        $validatedData = $request->validate([
            'status' => 'required|in:open,in_progress,completed,cancelled'
        ]);

        $project->update([
            'status' => $validatedData['status'],
            'updated_at' => now()
        ]);

        \Log::info('Project status updated', [
            'project_id' => $project->id,
            'old_status' => $project->getOriginal('status'),
            'new_status' => $validatedData['status'],
            'updated_by' => $user->id
        ]);

        return api()->data('project', $project)->build();
    }
}
