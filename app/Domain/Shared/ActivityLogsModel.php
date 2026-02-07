<?php

namespace App\Domain\Shared;

use Illuminate\Database\Eloquent\Model;

class ActivityLogsModel extends Model
{
    /**
     * Table Name
     * @var string
     */
    protected $table = "admin_activity_logs";

    /**
     * Primary Key
     * @var string
     */
    protected $primaryKey = "id";

    /**
     * guard
     */
    protected $guarded = [];
}
