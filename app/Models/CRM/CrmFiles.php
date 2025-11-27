<?php
declare(strict_types=1);

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\CRM\CrmFiles
 *
 * @property int $id
 * @property string|null $file_name
 * @property string|null $entity
 * @property string|null $user_name
 * @property string|null $token
 * @property string|null $download_url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles query()
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereEntity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereUserName($value)
 * @mixin \Eloquent
 * @property-read string $file_url
 * @property-read string $name
 * @method static \Illuminate\Database\Eloquent\Builder|CrmFiles whereToken($value)
 */
class CrmFiles extends Model
{
    const FOLDER = 'folder';
    const COMPANY = 'company';

    protected $appends = [
        'download_url',
    ];

    /**
     * @var array[]
     */
    protected $fillable= [
        'file_name',
        'entity',
        'company_id',
        'is_favorit',
        'token',
        'user_name',
    ];

    /**
     * @var string
     */
    public $table = 'crm_files';

    /**
     * @return string
     */
    public function getFileUrlAttribute(): string
    {
        return \Storage::disk('public')->url($this->pieceOfPath());
    }

    /**
     * @throws \Exception
     */
    public function deleteFile()
    {
        \Storage::disk('public')->delete($this->pieceOfPath());
        $this->delete();
    }

    /**
     * @return string
     */
    public function getDownloadUrlAttribute(): string
    {
        return route(locale() . '.download', $this->token);
    }

    /**
     * @return string
     */
    public function getNameAttribute(): string
    {
        $name = explode('.', $this->file_name);
        array_pop($name);
        return join('.', $name);
    }

    /**
     * @return string
     */
    public function pieceOfPath(): string
    {
        return $this->entity . '/' . $this->token;
    }
}
