<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmCompanyComments extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    public $table = 'crm_company_crm_comments';

    protected $fillable = [
        'company_id',
        'comment_id',
    ];
}
