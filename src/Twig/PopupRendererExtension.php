<?php

declare(strict_types=1);

namespace Abderrahim\SyliusPopupPlugin\Twig;

use Abderrahim\SyliusPopupPlugin\Service\PopupRendererInterface;
use Sylius\Component\Order\Context\CartContextInterface;
use Sylius\Component\Order\Context\CartNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class PopupRendererExtension extends AbstractExtension
{
    public function __construct(
        private readonly PopupRendererInterface $popupRenderer,
        private readonly CartContextInterface $cartContext,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('popup_renderer_get_popups', [$this, 'getPopups']),
            new TwigFunction('popup_renderer_has_cart', [$this, 'hasCart']),
        ];
    }

    public function getPopups(Request $request): array
    {
        return $this->popupRenderer->getMatchingPopups($request);
    }

    public function hasCart(): bool
    {
        try {
            return !$this->cartContext->getCart()->isEmpty();
        } catch (CartNotFoundException) {
            return false;
        }
    }
}
