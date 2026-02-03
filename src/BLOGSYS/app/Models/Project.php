<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Project extends Model
{

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    function getProjectStatusAttribute()
    {
        $statuses = [
            0 => 'Inactive',
            1 => 'Beta',
            2 => 'Active',
        ];

        return $statuses[$this->status] ?? 'Beta';
    }

}
