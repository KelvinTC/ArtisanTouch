<template>
    <div class="order-manager">
        <div class="order-header">
            <h2><i class="fas fa-clipboard-list"></i> Order Management</h2>
            <div class="order-filters">
                <select v-model="selectedStatus" @change="loadOrders">
                    <option value="">All Orders</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="paid">Paid</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
        </div>

        <!-- Orders List -->
        <div class="orders-list" v-if="orders.length > 0">
            <div v-for="order in orders" :key="order.id" class="order-card">
                <div class="order-main">
                    <div class="order-info">
                        <h3>Order #{{ order.id }}</h3>
                        <p class="client-name">
                            <i class="fas fa-user"></i> {{ order.client?.name || 'Unknown Client' }}
                        </p>
                        <p class="order-price">
                            <i class="fas fa-dollar-sign"></i> ${{ order.price }}
                        </p>
                        <p class="order-date">
                            <i class="fas fa-calendar"></i> Due: {{ formatDate(order.due_date) }}
                        </p>
                    </div>
                    <div class="order-status">
                        <span :class="'status-badge status-' + order.status">
                            {{ capitalizeStatus(order.status) }}
                        </span>
                        <div class="order-actions">
                            <button v-if="canUpdateStatus(order.status)" 
                                    @click="updateOrderStatus(order)" 
                                    class="btn-primary">
                                {{ getNextStatusAction(order.status) }}
                            </button>
                            <button @click="viewOrderDetails(order)" class="btn-secondary">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button @click="contactClient(order)" class="btn-secondary">
                                <i class="fas fa-message"></i> Message
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Project Details -->
                <div v-if="order.project" class="order-project">
                    <h4><i class="fas fa-tasks"></i> Project: {{ order.project.title }}</h4>
                    <p>{{ order.project.description }}</p>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="empty-state">
            <i class="fas fa-clipboard-list"></i>
            <h3>No Orders Found</h3>
            <p v-if="selectedStatus">No orders with status "{{ selectedStatus }}" found.</p>
            <p v-else>You haven't received any orders yet. Keep showcasing your work!</p>
            <router-link to="/portfolio" class="btn-primary">
                <i class="fas fa-images"></i> Update Portfolio
            </router-link>
        </div>

        <!-- Order Details Modal -->
        <div v-if="selectedOrder" class="modal-overlay" @click="closeOrderModal">
            <div class="modal-content" @click.stop>
                <div class="modal-header">
                    <h3>Order #{{ selectedOrder.id }} Details</h3>
                    <button @click="closeOrderModal" class="close-btn">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="order-details">
                    <div class="detail-section">
                        <h4>Client Information</h4>
                        <p><strong>Name:</strong> {{ selectedOrder.client?.name }}</p>
                        <p><strong>Email:</strong> {{ selectedOrder.client?.email }}</p>
                        <p v-if="selectedOrder.client?.phone"><strong>Phone:</strong> {{ selectedOrder.client?.phone }}</p>
                    </div>
                    
                    <div class="detail-section" v-if="selectedOrder.project">
                        <h4>Project Details</h4>
                        <p><strong>Title:</strong> {{ selectedOrder.project.title }}</p>
                        <p><strong>Description:</strong> {{ selectedOrder.project.description }}</p>
                        <p v-if="selectedOrder.project.budget"><strong>Budget:</strong> ${{ selectedOrder.project.budget }}</p>
                    </div>
                    
                    <div class="detail-section">
                        <h4>Order Information</h4>
                        <p><strong>Status:</strong> {{ capitalizeStatus(selectedOrder.status) }}</p>
                        <p><strong>Price:</strong> ${{ selectedOrder.price }}</p>
                        <p><strong>Due Date:</strong> {{ formatDate(selectedOrder.due_date) }}</p>
                        <p><strong>Created:</strong> {{ formatDate(selectedOrder.created_at) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "OrderManager",
    data() {
        return {
            orders: [],
            selectedStatus: '',
            selectedOrder: null,
            loading: false
        }
    },
    mounted() {
        this.loadOrders();
    },
    methods: {
        async loadOrders() {
            try {
                this.loading = true;
                const params = this.selectedStatus ? `?status=${this.selectedStatus}` : '';
                const response = await axios.get(`/api/artisan/orders${params}`);
                console.log('Orders API response:', response.data);
                
                // Extract orders from the response structure
                if (response.data && response.data.body && response.data.body.orders) {
                    this.orders = response.data.body.orders;
                } else if (response.data && response.data.body) {
                    // Check if body is an array (orders directly in body)
                    this.orders = Array.isArray(response.data.body) ? response.data.body : [];
                } else {
                    this.orders = [];
                }
                
                console.log('Loaded orders:', this.orders);
            } catch (error) {
                console.error('Error loading orders:', error);
                window.Swal.fire('Error!', 'Failed to load orders', 'error');
            } finally {
                this.loading = false;
            }
        },
        async updateOrderStatus(order) {
            const nextStatus = this.getNextStatus(order.status);
            const action = this.getNextStatusAction(order.status);
            
            const result = await window.Swal.fire({
                title: `${action}?`,
                text: `Are you sure you want to ${action.toLowerCase()} this order?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: `Yes, ${action}`
            });

            if (result.isConfirmed) {
                try {
                    console.log('Updating order status:', { orderId: order.id, currentStatus: order.status, nextStatus });
                    const response = await axios.put(`/api/artisan/orders/${order.id}/status`, {
                        status: nextStatus
                    });
                    console.log('Order status update response:', response.data);
                    
                    if (response.data.success) {
                        window.Swal.fire('Success!', `Order ${action.toLowerCase()}ed successfully`, 'success');
                        this.loadOrders();
                    } else {
                        window.Swal.fire('Error!', response.data.message || 'Failed to update order status', 'error');
                    }
                } catch (error) {
                    console.error('Error updating order status:', error);
                    console.error('Error response:', error.response?.data);
                    
                    const errorMessage = error.response?.data?.message || 'Failed to update order status';
                    window.Swal.fire('Error!', errorMessage, 'error');
                }
            }
        },
        viewOrderDetails(order) {
            this.selectedOrder = order;
        },
        closeOrderModal() {
            this.selectedOrder = null;
        },
        contactClient(order) {
            this.$router.push(`/messages?client=${order.client?.id}`);
        },
        canUpdateStatus(status) {
            return ['pending', 'confirmed', 'paid'].includes(status);
        },
        getNextStatus(currentStatus) {
            const statusFlow = {
                'pending': 'confirmed',
                'confirmed': 'paid', 
                'paid': 'completed'
            };
            return statusFlow[currentStatus];
        },
        getNextStatusAction(currentStatus) {
            const actions = {
                'pending': 'Confirm Order',
                'confirmed': 'Mark as Paid',
                'paid': 'Complete Order'
            };
            return actions[currentStatus] || '';
        },
        capitalizeStatus(status) {
            return status.charAt(0).toUpperCase() + status.slice(1);
        },
        formatDate(date) {
            if (!date) return 'Not set';
            return new Date(date).toLocaleDateString();
        }
    }
}
</script>

<style scoped>
.order-manager {
    padding: 20px;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.order-header h2 {
    color: #333;
    margin: 0;
}

.order-filters select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background: white;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border-left: 4px solid #ff9800;
}

.order-main {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.order-info h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 1.2rem;
}

.order-info p {
    margin: 5px 0;
    color: #666;
    display: flex;
    align-items: center;
    gap: 8px;
}

.order-info i {
    width: 16px;
    color: #ff9800;
}

.client-name {
    font-weight: 600;
    color: #333 !important;
}

.order-price {
    font-weight: 700;
    color: #ff9800 !important;
    font-size: 1.1rem;
}

.order-status {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.status-confirmed {
    background: rgba(33, 150, 243, 0.1);
    color: #2196f3;
}

.status-paid {
    background: rgba(156, 39, 176, 0.1);
    color: #9c27b0;
}

.status-completed {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
}

.order-actions {
    display: flex;
    gap: 10px;
}

.order-project {
    border-top: 1px solid #eee;
    padding-top: 15px;
    margin-top: 15px;
}

.order-project h4 {
    margin: 0 0 10px 0;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}

.order-project p {
    color: #666;
    margin: 0;
    line-height: 1.5;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #ddd;
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    border-radius: 10px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #eee;
}

.close-btn {
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    color: #666;
}

.order-details {
    padding: 20px;
}

.detail-section {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0f0f0;
}

.detail-section:last-child {
    border-bottom: none;
}

.detail-section h4 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 1.1rem;
}

.detail-section p {
    margin: 5px 0;
    color: #666;
}

.btn-primary,
.btn-secondary {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-primary {
    background: #ff9800;
    color: white;
}

.btn-primary:hover {
    background: #f57c00;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .order-main {
        flex-direction: column;
        gap: 15px;
    }
    
    .order-status {
        align-items: flex-start;
    }
    
    .order-actions {
        flex-wrap: wrap;
    }
}
</style>