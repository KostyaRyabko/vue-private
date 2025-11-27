<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Models\User;
use CurrentSeller;
use App\Http\Controllers\Controller;
use App\Models\CRM\CrmFiles;
use App\Models\Traits\UploadTrait;
use App\Services\CRM\FolderService;
use App\Models\CRM\Folder;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

/**
 * FolderController
 */
class FolderController extends Controller
{
    use UploadTrait;

    /**
     * @var FolderService
     */
    private $folderService;

    /**
     * @param FolderService $folderService
     */
    public function __construct(FolderService $folderService)
    {
        $this->folderService = $folderService;
        $this->rules = [
            'uploaded_files.*' => 'required|max:100048'
        ];
    }

    /**
     * @return Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        $folders = Folder::rootFolders()->get();
        $folders->load('children.files', 'files');
        return view('crm.folder.index', ['folders' => $folders]);
    }

    /**
     * @param Request $request
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function uploadFilesToFolder(Request $request)
    {
        return $this->uploadFiles($request, CrmFiles::FOLDER, CurrentSeller::user()->name, new Folder());
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function ajaxResponseFileUpload(Request $request): JsonResponse
    {
        return response()->json($this->uploadFilesToFolder($request));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createFolder(Request $request): JsonResponse
    {
        $folder = Folder::create([
            'name' => $request->post('name'),
            'parent_id' => $request->post('parent_id', 0) != 0 ? $request->post('parent_id', 0) : null,
            'user_id' => CurrentSeller::user()->id,
            'company_id' => $request->post('company_id')
        ]);
        $folder->dateView = $folder->created_at->format('d.m.Y');
        $folder->userName = $folder->user->name;
        return response()->json($folder);
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function renameFileOrFolder(Request $request)
    {
        //TODO переделать на ajax
        // TODO folder & file вынести в константы и поменять в блейде
        $request->validate([
            'name' => 'required'
        ]);
        if ($request->post('type') === 'folder') {
            Folder::whereId($request->post('id'))->update(['name' => $request->post('name'), 'is_favorit' => $request->post('is_favorit')]);
        } else {
            $file = CrmFiles::findOrFail($request->post('id'));
            $extension = explode('.', $file->file_name);
            $extension = end($extension);
            $file->update(['file_name' => $request->post('name') . '.' . $extension, 'is_favorit' => $request->post('is_favorit')]);
        }
        session()->flash('success', 'namn uppdaterat');
        return redirect(route(locale() . '.folders'));
    }

    public function deleteFiles(Request $request)
    {
        $this->folderService->delete($request);
    }
}
