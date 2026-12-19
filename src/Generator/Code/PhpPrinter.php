<?php
/*
 * PSX is an open source PHP framework to develop RESTful APIs.
 * For the current version and information visit <https://phpsx.org>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace PSX\Schema\Generator\Code;

use PhpParser\Node;
use PhpParser\PrettyPrinter\Standard;

/**
 * Separates the imports from the class and the members of a class with an empty line, only simple properties are kept
 * together
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class PhpPrinter extends Standard
{
    protected function pStmts(array $nodes, bool $indent = true): string
    {
        $result = '';
        $previous = null;
        foreach ($nodes as $node) {
            if ($previous !== null && $this->needsEmptyLine($previous, $node)) {
                $result.= "\n";
            }

            $result.= parent::pStmts([$node], $indent);
            $previous = $node;
        }

        return $result;
    }

    private function needsEmptyLine(Node $previous, Node $node): bool
    {
        if ($previous instanceof Node\Stmt\Use_) {
            return !$node instanceof Node\Stmt\Use_;
        }

        if ($node instanceof Node\Stmt\Property || $node instanceof Node\Stmt\ClassMethod) {
            return !($this->isSimpleProperty($previous) && $this->isSimpleProperty($node));
        }

        return false;
    }

    private function isSimpleProperty(Node $node): bool
    {
        return $node instanceof Node\Stmt\Property && $node->getComments() === [] && $node->attrGroups === [];
    }
}
