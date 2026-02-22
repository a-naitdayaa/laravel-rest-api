<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    private const FILTERABLE = [
        'first_name',
        'last_name',
        'email',
        'company',
        'country',
        'city',
        'website'
    ];
    private const SORTABLE = [
        'customer_id',
        'first_name',
        'last_name',
        'company',
        'country',
        'city',
        'email',
        'subscription_date',
    ];
    public function index(Request $request)
    {
        $query = Customer::query();

        //Filtering
        if ($filters = $request->query('filter')) {
            foreach ($filters as $field => $value) {
                if (in_array($field, self::FILTERABLE)) {
                    $query->where($field, 'like', "%{$value}%");
                }
            }
        }

        //Sorting
        if ($sort = $request->query('sort')) {
            foreach ($sort as $field => $direction) {
                if (in_array($field, self::SORTABLE)) {
                    $query->orderBy($field, $direction);
                }
            }
        }

        //Pagination
        $page = $request->query('page')['number'] ?? 1;
        $size = min($request->query('page')['size'] ?? 10, 100);
        $customers = $query->paginate($size, ['*'], 'page', $page);

        return response()->json([
            'data'  => $customers->map(fn($c) => [
                'id'    => $c->id,
                'name'  => "{$c->first_name} {$c->last_name}",
                'email' => $c->email,
            ]),
            'links' => [
                'first' => $customers->url(1),
                'last'  => $customers->url($customers->lastPage()),
                'prev'  => $customers->previousPageUrl(),
                'next'  => $customers->nextPageUrl(),
            ],
            'meta'  => [
                'current_page' => $customers->currentPage(),
                'from'         => $customers->firstItem(),
                'last_page'    => $customers->lastPage(),
                'path'         => $customers->path(),
                'per_page'     => $customers->perPage(),
                'to'           => $customers->lastItem(),
                'total'        => $customers->total(),
            ],
        ])->header('x-api-version', 'v1');
    }
}
