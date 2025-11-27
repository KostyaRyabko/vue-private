<?php
declare(strict_types=1);

namespace App\Models\Traits;

use App\Http\Controllers\CRM\CallListController;
use App\Models\CRM\CrmFiles;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Redirect;
use Validator;

/**
 * Trait UploadTrait
 * @package App\Models\Traits
 */
trait UploadTrait
{
    use UserLogTrait;

    protected $rules = [
        'uploaded_file.*' => 'mimes:png,jpeg,jpg,pgf|max:2048'
    ];

    /**
     * @param $request
     * @param $entity
     * @param $userName
     * @param $object
     * @param null $tab
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function uploadFiles($request, $entity, $userName, $object, $tab = null)
    {
        $messages = [
            'uploaded_files.*' => 'Mime type wrong'
        ];

        $validator = Validator::make($request->all(), $this->rules, $messages);
        if (!$validator->fails()) {
            $files = [];
            foreach ($request->file('uploaded_files') as $file) {

                $name = $file->getClientOriginalName();
                $token = (string) \Str::uuid();
                $file->move(storage_path() . '/app/public/' . $entity . '/', $token);

                $crmFile = CrmFiles::create([
                    'file_name' => $name,
                    'token' => $token,
                    'entity' => $entity,
                    'user_name' => $userName,
                    'company_id' => $request->post('company_id')
                ]);

                $entity_object = $object::find($request->entity_id);

                $entity_object->files()->attach($crmFile->id);

                $this->userLog(['id' => $request->entity_id],['file_name' => $name], $entity, $userName, CallListController::ACTION_CREATE, CallListController::UPLOAD_FILE, 'file');

                $files[] = $crmFile;
            }

            session()->flash('success', __('crm.file_uploaded'));
            if($tab !== null) {
                return redirect($tab);
            }

            if($request->ajax()) {
                return response()->json($files);
            } else {
                return back();
            }
        } else {
            return Redirect::back()->withErrors($validator);
        }
    }


}

