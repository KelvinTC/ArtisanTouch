<?php
/** @noinspection MethodShouldBeFinalInspection */
/** @noinspection MissingParameterTypeDeclarationInspection */
namespace App\filters;


use App\filters\core\ModelFilter;

class ReportRequestFilter extends ModelFilter
{
    protected  $filters = [
        'search'
    ];

    protected  $equal = [
        'id',
    ];

    protected  $dates = [
        'created_at',
        'updated_at'
    ];
    protected  $sort = [
        'id',
        'created_at',
        'updated_at',
    ];

    protected $search = [
      'report.name',
      'report.description',
    ];

}
