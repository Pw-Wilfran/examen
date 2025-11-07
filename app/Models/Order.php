<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'date',
        'name',
        'address',
        'phone',
        'status',
        'quantity',
        'product_id',
        'service_id',
        'company_id',
        'user_id'

    ];


    protected $allowIncluded = [
        'user',
        'product',
        'service'
    ];

    protected $allowFilter = [
        'id',
        'date',
        'name',
        'address',
        'phone',
        'status',
        'quantity'
    ];

    protected $allowSort = [
        'id',
        'date',
        'name',
        'address',
        'phone',
        'status',
        'quantity'
    ];

    public function user()
    {
        return $this->belonTo(User::class);
    }

    public function company()
    {
        return $this->belonTo(Company::class);
    }

    public function product()
    {
        return $this->belonTo(Product::class);
    }

    public function service()
    {
        return $this->belonTo(Service::class);
    }


    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }

        $relations  = explode(',', request('included'));

        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {

            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }

    public function scopeFilter(Builder $query)
    {

        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');

        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {

            if ($allowFilter->contains($filter)) {

                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }

    public function scopeSort(Builder $query)
    {

        if (empty($this->allowSort) || empty(request('sort'))) {
            return;
        }

        $sortFields = explode(',', request('sort'));
        $allowSort = collect($this->allowSort);

        foreach ($sortFields as $sortField) {

            $direction = 'asc';

            if (substr($sortField, 0, 1) == '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }
            if ($allowSort->contains($sortField)) {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    public function scopetOrPanate(Builder $query)
    {
        if (request('perPa')) {
            $perPa = intval(request('perPa'));

            if ($perPa) {
                return $query->panate($perPa);
            }
        }
        return $query->t();
    }
}
