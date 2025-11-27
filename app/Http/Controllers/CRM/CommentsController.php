<?php
declare(strict_types=1);

namespace App\Http\Controllers\CRM;

use App\Models\CRM\Contact;
use CurrentSeller;
use App\Http\Controllers\Controller;
use App\Models\CRM\Company;
use App\Models\CRM\CrmComments;
use App\Models\Traits\UploadTrait;
use App\Models\Traits\UserLogTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * CommentsController
 */
class CommentsController extends Controller
{
    use UploadTrait, UserLogTrait;

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function addNewComment(Request $request): JsonResponse
    {
        // TODO вынести в один метод
        $request->validate([
            'comment' => 'required',
        ]);
        if($request->ajax()) {
            if($request->company_id !== null && $request->company_id !== '') {
                $company = Company::find($request->company_id);
                $comment = CrmComments::create([
                    'entity' => $request->entity ?? 'company',
                    'comment' => $request->comment,
                    'user_name' => CurrentSeller::user()->name
                ]);

                $company->comments()->attach($comment->id);

                if($request->primary_contact_id !== null && $request->primary_contact_id !== '') {
                    $contact = Contact::where('primary_id', $request->primary_contact_id)->first();
                    $this->userLog(
                        ['id' => $request->primary_contact_id],
                        ['comment' => $request->comment],
                        'company', CurrentSeller::user()->name,
                        CallListController::ACTION_CREATE,
                        CallListController::ADD_NEW_COMMENT,
                        'comment',
                        $contact->name
                    );
                } elseif ($request->contact_id !== null && $request->contact_id !== '') {
                    $contact = Contact::find($request->contact_id);
                    $this->userLog(
                        ['id' => $request->contact_id],
                        ['comment' => $request->comment],
                        'contact',
                        CurrentSeller::user()->name,
                        CallListController::ACTION_CREATE,
                        CallListController::ADD_NEW_COMMENT,
                        'comment',
                        $contact->name);
                } else {
                    $this->userLog(['id' => $request->company_id],['comment' => $request->comment], 'company', CurrentSeller::user()->name, CallListController::ACTION_CREATE, CallListController::ADD_NEW_COMMENT, 'comment');
                }

                return response()->json($comment);
            }

            if($request->primary_contact_id !== null && $request->primary_contact_id !== '') {
                $contact = Contact::where('primary_id', $request->primary_contact_id)->first();
                $comment = CrmComments::create([
                    'entity' => $request->entity ?? 'company',
                    'comment' => $request->comment,
                    'user_name' => CurrentSeller::user()->name
                ]);

                $contact->comments()->attach($comment->id);

                $this->userLog(
                    ['id' => $request->primary_contact_id],
                    ['comment' => $request->comment],
                    'company', CurrentSeller::user()->name,
                    CallListController::ACTION_CREATE,
                    CallListController::ADD_NEW_COMMENT,
                    'comment',
                    $contact->name
                );

                return response()->json($comment);
            }

            if($request->contact_id !== null && $request->contact_id !== '') {
                $contact = Contact::wherePrimaryId($request->contact_id)->first();
                $comment = CrmComments::create([
                    'entity' => $request->entity ?? 'contact',
                    'comment' => $request->comment,
                    'user_name' => CurrentSeller::user()->name
                ]);

                $contact->comments()->attach($comment->id);

                $this->userLog(
                    ['id' => $request->contact_id],
                    ['comment' => $request->comment],
                    'contact',
                    CurrentSeller::user()->name,
                    CallListController::ACTION_CREATE,
                    CallListController::ADD_NEW_COMMENT,
                    'comment',
                    $contact->name);

                return response()->json($comment);
            }
        }

        return response()->json('Not ajax');
    }

    public function editComment(Request $request)
    {
        if($request->ajax()) {
            // TODO вынести в один метод
            if($request->company_id !== null && $request->company_id !== '') {
                $model = CrmComments::find($request->comment_id);
                $original = [
                    'id' => $request->company_id,
                    'comment' => $model->getOriginal()['comment']
                ];

                $model->comment = $request->comment ?? null;
                $model->entity = 'company';
                $model->save();

                if($request->contact_id !== null && $request->contact_id !== '') {
                    $contact = Contact::find($request->contact_id);
                    $this->userLog(
                        $original,
                        $model->getChanges(),
                        'company',
                        CurrentSeller::user()->name,
                        CallListController::ACTION_UPDATE,
                        CallListController::EDIT_COMMENT,
                        'comment',
                        $contact->name
                    );
                } else {
                    $this->userLog(
                        $original,
                        $model->getChanges(),
                        'company',
                        CurrentSeller::user()->name,
                        CallListController::ACTION_UPDATE,
                        CallListController::EDIT_COMMENT,
                        'comment');
                }
            }

            if($request->contact_id !== null && $request->contact_id !== '') {
                $model = CrmComments::find($request->comment_id);
                $original = [
                    'id' => $request->contact_id,
                    'comment' => $model->getOriginal()['comment']
                ];

                $model->comment = $request->comment ?? null;
                $model->entity = 'contact';
                $model->save();

                $this->userLog($original,$model->getChanges(), 'contact', CurrentSeller::user()->name, CallListController::ACTION_UPDATE, CallListController::DELETE_COMMENT, 'comment');
            }
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function liveEditComment(Request $request): JsonResponse
    {
        if($request->ajax()) {
            // TODO вынести в один метод

            if($request->item !== null) {
                $data = json_decode($request->item);

                if($data->contact_id !== null && $data->contact_id !== '') {
                    $model = CrmComments::find($data->comment_id);
                    $original = [
                        'id' => $data->contact_id,
                        'comment' => $model->getOriginal()['comment']
                    ];

                    $model->comment = $request->value ?? null;
                    $model->entity = 'contact';
                    $model->save();

                    $this->userLog($original,$model->getChanges(),
                        'contact',
                        CurrentSeller::user()->name,
                        CallListController::ACTION_UPDATE,
                        CallListController::DELETE_COMMENT,
                        'comment'
                    );
                }
            }

            return response()->json($request->value);
        }
    }

    public function removeComment(Request $request)
    {
        if($request->ajax()) {
            // TODO вынести в один метод
            if($request->company_id !== null && $request->company_id !== '') {
                $company = Company::find($request->company_id);
                $comment = CrmComments::find($request->comment_id);

                if($request->contact_id !== null && $request->contact_id !== '') {
                    $contact = Contact::find($request->contact_id);
                    $this->userLog(
                        ['id' => $company->id],
                        ['comment' =>  $comment->comment],
                        'company',
                        CurrentSeller::user()->name,
                        CallListController::ACTION_REMOVE,
                        CallListController::DELETE_COMMENT,
                        'comment',
                        $contact->name
                    );
                }else {
                    $this->userLog(['id' => $company->id],['comment' =>  $comment->comment], 'company', CurrentSeller::user()->name, CallListController::ACTION_REMOVE, CallListController::DELETE_COMMENT, 'comment');
                }

                $company->comments()->detach($comment->id);
                $comment->delete();
            }

            if($request->contact_id !== null && $request->contact_id !== '') {
                $contact = Contact::find($request->contact_id);
                $comment = CrmComments::find($request->comment_id);

                $this->userLog(
                    ['id' => $contact->id],
                    ['comment' =>  $comment->comment],
                    'contact',
                    CurrentSeller::user()->name,
                    CallListController::ACTION_REMOVE,
                    CallListController::DELETE_COMMENT,
                    'comment',
                    $contact->name
                );

                $contact->comments()->detach($comment->id);
                $comment->delete();
            }
        }
    }
}
