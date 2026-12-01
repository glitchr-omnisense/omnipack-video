<?php

namespace Base\Video\Controller\Admin\VideoComment;

use Base\Video\Entity\VideoComment;
use Symfony\Component\HttpFoundation\Response;

/**
 * A comment moderated (approved, marked as spam, trashed): the change made, saved, said; then the list.
 */
trait ModeratesComment
{
    private function moderate(string $entityId, callable $change, string $flash): Response
    {
        /** @var VideoComment $comment */
        $comment = $this->findEntity($entityId);
        $change($comment);
        $this->unitOfWork()->flush();
        $this->addFlash('success', $flash);

        return $this->redirectToIndex();
    }
}
