<?php

declare(strict_types=1);

namespace Abderrahim\SyliusPopupPlugin\EventListener;

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Resource\Factory\FactoryInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\EventDispatcher\GenericEvent;

/**
 * Keeps an email captured by a popup: the matching Sylius customer (created as a guest if needed)
 * is subscribed to the newsletter.
 */
#[AsEventListener(event: 'sylius_popup.email_captured')]
final class NewsletterSubscriptionListener
{
    public function __construct(
        private readonly RepositoryInterface $customerRepository,
        private readonly FactoryInterface $customerFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly bool $enabled = true,
    ) {
    }

    public function __invoke(GenericEvent $event): void
    {
        $email = $event->hasArgument('email') ? $event->getArgument('email') : null;
        if (!$this->enabled || !\is_string($email) || '' === $email) {
            return;
        }

        $customer = $this->customerRepository->findOneBy(['emailCanonical' => mb_strtolower($email)]);

        if (!$customer instanceof CustomerInterface) {
            /** @var CustomerInterface $customer */
            $customer = $this->customerFactory->createNew();
            $customer->setEmail($email);
            $this->entityManager->persist($customer);
        }

        $customer->setSubscribedToNewsletter(true);
        $this->entityManager->flush();
    }
}
