<?php

namespace Base\Video\Controller\Admin\Video;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Video\Controller\Admin\Crud\VideoCrudController;
use Base\Video\Entity\Video;
use Base\Video\Service\Moderation;
use Symfony\Component\HttpFoundation\Response;

#[CrudAction('/{entityId}/restore', crud: VideoCrudController::class)]
final class Restore extends AbstractCrudAction
{
    public function __construct(private readonly Moderation $moderation)
    {
    }

    public function __invoke(string $entityId): Response
    {
        /** @var Video $video */
        $video = $this->findEntity($entityId);
        $this->moderation->restore($video);
        $this->addFlash('success', '@video.admin.video.flash.restored');

        return $this->redirectToIndex();
    }
}
