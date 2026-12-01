<?php

namespace Base\Video\Controller\Admin\VideoComment;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Video\Controller\Admin\Crud\VideoCommentCrudController;
use Base\Video\Entity\VideoComment;
use Symfony\Component\HttpFoundation\Response;

#[CrudAction('/{entityId}/trash', crud: VideoCommentCrudController::class)]
final class Trash extends AbstractCrudAction
{
    use ModeratesComment;

    public function __invoke(string $entityId): Response
    {
        return $this->moderate($entityId, fn (VideoComment $c) => $c->trash()->setPinned(false), '@video.admin.comment.flash.trashed');
    }
}
