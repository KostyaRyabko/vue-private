<?php
declare(strict_types=1);

namespace App\Services\CRM;

use App\Models\CRM\CrmFiles;
use App\Models\CRM\Folder;
use Illuminate\Http\Request;

class FolderService
{
    /**
     * @param Request $request
     * @throws \Exception
     */
    public function delete(Request $request)
    {
        $folders = $request->post('folder_ids', []);
        if (!empty($folders)) {
            foreach ($folders as $folder) {
                /** @var Folder $folder */
                $folder = Folder::with('children')->find($folder);
                $this->deleteChildrenFolders($folder);
            }
        }
        if (!empty($request->post('files', []))) {
            $files = CrmFiles::find($request->post('files'));
            foreach ($files as $file) {
                $file->deleteFile();
            }
        }
    }

    /**
     * @param Folder $folder
     * @throws \Exception
     */
    private function deleteChildrenFolders(Folder $folder)
    {
        if ($folder->children) {
            /**
             * @var Folder $childFolder
             */
            foreach ($folder->children as $childFolder) {
                $this->deleteChildrenFolders($childFolder);
                $childFolder->delete();
            }
        }
        $this->deleteFilesFromFolder($folder);
        $folder->delete();
    }

    /**
     * @param Folder $folder
     * @throws \Exception
     */
    private function deleteFilesFromFolder(Folder $folder)
    {
        /**
         * @var CrmFiles $file
         */
        foreach ($folder->files as $file) {
            $file->deleteFile();
        }
    }
}
