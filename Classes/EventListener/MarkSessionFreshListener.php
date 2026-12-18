<?php

declare(strict_types=1);

/*
 * This file is part of the package mfc/oauth2.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace Mfc\OAuth2\EventListener;

use Mfc\OAuth2\Identity\SessionFreshness;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Authentication\Event\AfterUserLoggedInEvent;

/**
 * Records when a backend session was created by a real login
 */
final readonly class MarkSessionFreshListener
{
    public function __construct(private SessionFreshness $sessionFreshness) {}

    public function __invoke(AfterUserLoggedInEvent $event): void
    {
        $user = $event->getUser();
        if ($user instanceof BackendUserAuthentication) {
            $this->sessionFreshness->markLogin($user);
        }
    }
}
