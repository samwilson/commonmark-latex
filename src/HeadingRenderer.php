<?php

declare(strict_types=1);

namespace Samwilson\CommonMarkLatex;

use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

class HeadingRenderer implements NodeRendererInterface
{
    /**
     * {@inheritDoc}
     *
     * @param Heading $node
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer)
    {
        Heading::assertInstanceOf($node);
        $sec = 'section';
        if ($node->getLevel() === 2) {
            $sec = 'subsection';
        } elseif ($node->getLevel() === 3) {
            $sec = 'subsubsection';
        } elseif ($node->getLevel() === 4) {
            $sec = 'paragraph';
        } elseif ($node->getLevel() === 5 || $node->getLevel() === 6) {
            $sec = 'subparagraph';
        }

        return '\\' . $sec . '{' . $childRenderer->renderNodes($node->children()) . '}';
    }
}
