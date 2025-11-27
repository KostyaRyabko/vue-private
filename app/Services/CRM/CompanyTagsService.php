<?php
namespace App\Services\CRM;

use App\Models\CRM\CompanyTags;
use App\Models\CRM\CompanyTagsRelation;
use App\Models\CRM\Company;
use Illuminate\Http\Request;

class CompanyTagsService {
    public function create(Company $company, $tags) {
        $tagsIds = [];
        $tagsList = [];

        foreach ($tags as $tag) {

            $tagItem = CompanyTags::where('tag_name', '=', $tag)->first();
            if ($tagItem === null) {
                $tagItem = CompanyTags::createCompanyTag($tag);

            }
            $tagsIds[] = $tagItem->id;
        }


        foreach ($tagsIds as $item) {
            if (!CompanyTagsRelation::where([
                ['tag_id', '=', $item],
                ['company_id', '=', $company->id]
            ])->exists()) {
                CompanyTagsRelation::insert(['tag_id' => $item, 'company_id' => $company->id]);
                $tagsList[] = $item;
            }
        }


        $tagsModels = CompanyTags::find($tagsList);
        return $tagsModels;
    }

    public function delete(Company $company, CompanyTags $tag) {
        CompanyTagsRelation::where([
            ['tag_id', '=', $tag->id],
            ['company_id', '=', $company->id]
        ])->delete();
    }
}
