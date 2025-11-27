<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\CRM\CrmCustomer
 *
 * @property int $id
 * @property int|null $primary_id
 * @property int|null $company_id
 * @property string|null $name
 * @property string|null $orgnumber
 * @property string|null $vat
 * @property string|null $invoice_email
 * @property string|null $address
 * @property string|null $zip
 * @property string|null $city
 * @property string|null $email
 * @property string|null $primary_contact
 * @property string|null $customer_mail_contact
 * @property string|null $extra_invoice_email
 * @property bool $is_blocked
 * @property string|null $is_blocked_text
 * @property int $amount_of_employee
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\CRM\Company|null $company
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer newQuery()
 * @method static \Illuminate\Database\Query\Builder|CrmCustomer onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereAmountOfEmployee($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereCustomerMailContact($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereExtraInvoiceEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereInvoiceEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereOrgnumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer wherePrimaryContact($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer wherePrimaryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereVat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereZip($value)
 * @method static \Illuminate\Database\Query\Builder|CrmCustomer withTrashed()
 * @method static \Illuminate\Database\Query\Builder|CrmCustomer withoutTrashed()
 * @mixin \Eloquent
 * @property string|null $comment
 * @method static \Illuminate\Database\Eloquent\Builder|CrmCustomer whereComment($value)
 */
class CrmCustomer extends Model
{
    use HasFactory, SoftDeletes;

    public $fillable = [
        'primary_id',
        'name',
        'orgnumber',
        'vat',
        'invoice_email',
        'address',
        'zip',
        'city',
        'email',
        'primary_contact',
        'customer_mail_contact',
        'extra_invoice_email',
        'company_id',
        'amount_of_employee',
        'comment',
        'is_blocked',
        'is_blocked_text',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
