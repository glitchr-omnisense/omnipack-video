<?php

namespace Base\Video\Controller\Admin\VideoComment;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Video\Controller\Admin\Crud\VideoCommentCrudController;
use Base\Video\Entity\VideoComment;
use Symfony\Component\HttpFoundation\Response;

#[CrudAction('/{entityId}/approve', crud: VideoCommentCrudController::class)]
final class Approve extends AbstractCrudAction
{
    use ModeratesComment;

    public function __invoke(string $entityId): Response
    {
        return $this->moderate($entityId, fn (VideoComment $c) => $c->approve(), '@video.admin.comment.flash.approved');
    }
}
