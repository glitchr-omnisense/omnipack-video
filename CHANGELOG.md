# Changelog

## 3.2.0

The player moves where the visitor wants it, and no longer stops a film behind their back.

- A stage of another film no longer replaces the film that is playing: it goes on in the corner, and the stage offers
  its own with a "Play here" button (`[data-video-here]`, `.video-stage.is-offered`). A stage that starts by itself
  (`autoplay: true`) still takes over; the film's page (`watch.html.twig`) now does, so a film the visitor picks
  plays. Such a start is asked again once the film can play (a `play()` sent while it loads is dropped).
- A detach button in the dock (`[data-video-detach]`): the film goes to the corner while its stage stays in the page
  (`.is-away` on both); "Play here" or the corner's `[data-video-attach]` brings it back. Paused in the corner, the
  mini-player stays until closed; closed while its stage is in the page, it goes back there.
- The dock glides between the stage, the corner and the wide view; full screen comes forward and lands
  (`.video-dock.is-landing`). `prefers-reduced-motion` turns both off.
- New words: `player.detach`, `player.attach`, `player.here` (fr, en).

## 3.1.1

- The release of 3.1.0: PHPStan leaves src/Demo out (omnibridge/demo's interface, not installed by the CI).

## 3.1.0

Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2). Nothing changes in its code.

- The back office's actions are pages of their own (omnipack/admin 2.2's `#[CrudAction]`, required):
  `Controller\Admin\Video\Takedown`, `Restore` (with `Service\Moderation`) and `VideoComment\Approve`, `Spam`, `Trash`
  (`ModeratesComment`). `VideoCrudController::setVideoServices()` is gone. Routes, addresses, tokens and permissions
  unchanged.
- omnisense/omnibase 7.4, which moved the demonstration out of the core into omnibridge/demo: the
  pack does not require it, it suggests it. Its demonstration accounts (`src/Demo`) are declared where the package is
  installed and left out otherwise - `config/services.php` loads them only when `Base\Demo\DemoAccountProviderInterface`
  exists, and Symfony never loads an excluded class -, so `composer remove omnibridge/demo` leaves the pack working.
- `doctrine/orm` and `doctrine/doctrine-bundle` leave `require` (they stay in `require-dev` for the Doctrine half of
  the suite). A site on Doctrine requires them itself, with `omnibridge/doctrine`; one on Eloquent requires
  `omnibridge/eloquent` and makes its tables with `omnibridge:schema:create` (`omnibridge:schema:update --force` after
  an upgrade). `doctrine/collections` (the entities' collections, no ORM) is required; `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`; both bridges suggested.
- Tested without Doctrine: `tests/Kernel/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's namespaces
  absent, makes the schema with `omnibridge:schema:create` and writes and reads a channel.

## 3.0.0

The bundle presumes no provider: glitchr/typesense-bundle, the search server, is suggested.

### Changed

- `glitchr/typesense-bundle` moves from `require` to `suggest` (and `require-dev`). Without it the bundle boots,
  `Search\SafeIndexer` is not registered and the database answers the search (as when Typesense is down).
- `Entity\Video` no longer implements `Typesense\Bundle\TypesenseInterface` and has no `__typesenseGetter()`: the
  bundle indexes it through its mapping, its fields read by its own reader (optional since typesense-bundle 2.0;
  the document is the same). `__typesense()` stays, the film's title inside another's document.

### Added

- `tests/Kernel/WithoutSuggestedPackagesTest`: the bundle boots without glitchr/typesense-bundle.

## 2.0.0

omnibase/video is a video platform on omnisense/omnibase: members send their films and the platform runs them, visitors
watch, rate, comment and keep lists; channels, subscriptions, views, suggestions and moderation. It names only `Base\`
classes: its repositories extend `Base\Database\Repository\ServiceEntityRepository` and speak the core's finder
language, its services write through `Base\Contract\UnitOfWork` and read other classes through
`Base\Database\Repository\Repositories`. Each query is written once in the finder language, the views and suggestions
included (`findValuesBy()` with aggregates, `updateBy()`, `deleteBy()`, `sql()` for the popular films), and compiled by
the engine of the persistence chosen (omnibridge/doctrine or omnibridge/eloquent).
