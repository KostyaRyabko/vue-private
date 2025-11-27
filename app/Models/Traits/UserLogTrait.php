<?php
declare(strict_types=1);

namespace App\Models\Traits;

use App\Http\Controllers\CRM\CallListController;
use App\Models\CRM\UserLoggingActions;

/**
 * Trait UserLogTrait
 * @package App\Models\Traits
 */
trait UserLogTrait
{
    /**
     * @param array $original
     * @param array $changes
     * @param string $entity
     * @param string $userName
     * @param string $action
     * @param string|null $comment
     * @param string|null $identity
     * @param string|null $contact_name
     */
    public function userLog(
        array $original,
        array $changes,
        string $entity,
        string $userName,
        string $action,
        string $comment = null, string $identity = null, string $contact_name = null
    ): void {
        if ($action === CallListController::ACTION_UPDATE) {
            foreach ($changes as $index => $changeItem) {
                if ($index === 'updated_at') {
                    continue;
                }

                UserLoggingActions::create([
                    'user' => $userName,
                    'entity' => $entity,
                    'field_name' => $index,
                    'original_state' => $original[$index],
                    'changes_state' => $changeItem,
                    'entity_id' => $original['id'],
                    'action' => $action,
                    'comment' => $comment,
                    'identity' => $identity,
                    'contact_name' => $contact_name
                ]);
            }
        }

        if ($action === CallListController::ACTION_CREATE) {
            foreach ($changes as $index => $changeItem) {
                UserLoggingActions::create([
                    'user' => $userName,
                    'entity' => $entity,
                    'field_name' => $index,
                    'original_state' => '',
                    'changes_state' => $changeItem,
                    'entity_id' => $original['id'],
                    'action' => $action,
                    'comment' => $comment,
                    'identity' => $identity,
                    'contact_name' => $contact_name
                ]);
            }
        }

        if ($action === CallListController::ACTION_REMOVE) {

            foreach ($changes as $index => $changeItem) {

                UserLoggingActions::create([
                    'user' => $userName,
                    'entity' => $entity,
                    'field_name' => $index,
                    'original_state' => $changeItem,
                    'changes_state' => '',
                    'entity_id' => $original['id'],
                    'action' => $action,
                    'comment' => $comment,
                    'identity' => $identity,
                    'contact_name' => $contact_name
                ]);
            }
        }

    }

    /**
     * @param $changes
     * @return array
     */
    public function historyAdapter($changes, $helper): array
    {
        foreach ($changes as $index => &$change) {
            if(isset($helper[$index])) {
                $change = $this->helperHistory[$index] . ': ' . $change;
            }
        }

        return $changes;
    }
}
