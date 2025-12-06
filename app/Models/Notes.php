<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notes extends Model
{
    protected $table = 'notes';
    protected $primaryKey = 'idNote';

    protected $fillable = [ 
        'idUser',
        'noteTitle',
        'noteDescription',
        'idNoteCategories',
        'noteFinished',
    ];

    public $incrementing = true;
    public $timestamps = true;

    const CREATED_AT = 'noteWhenCreated';
    const UPDATED_AT = 'noteLastChange';

    public function author()
    {
        return $this->belongsTo(UserModel::class, 'idUser');
    }

    public function undone($noteId)
    {
        return $this->where('idNote', $noteId)->update(['noteFinished' => 0]);
    }

    public function done($noteId)
    {
        return  $this->where('idNote', $noteId)->update(['noteFinished' => 1]);
    }
}
