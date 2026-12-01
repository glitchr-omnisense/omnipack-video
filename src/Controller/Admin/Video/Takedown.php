<?php

namespace Base\Video\Controller\Admin\Video;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Video\Controller\Admin\Crud\VideoCrudController;
use Base\Video\Entity\Video;
use Base\Video\Service\Moderation;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/** A reason first (the DSA's statement of reasons, sent to the authors), then down. */
#[CrudAction('/{entityId}/takedown', methods: ['GET', 'POST'], csrf: false, crud: VideoCrudController::class)]
final class Takedown extends AbstractCrudAction
{
    public function __construct(private readonly Moderation $moderation)
    {
    }

    public function __invoke(Request $request, string $entityId): Response
    {
        /** @var Video $video */
        $video = $this->findEntity($entityId);
        $reason = trim((string) $request->request->get('reason', ''));
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('video-takedown', (string) $request->request->get('_token')) && '' !== $reason) {
            $this->moderation->takeDown($video, $reason);
            $this->addFlash('success', '@video.admin.video.flash.taken_down');

            return $this->redirectToIndex();
        }

        return $this->renderCrud('@Video/admin/video/takedown.html.twig', ['video' => $video, 'reasons' => Moderation::REASONS]);
    }
}
