<?php
/**
 * This file is part of the wangningkai/OLAINDEX.
 * (c) wangningkai <i@ningkai.wang>
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace App\Service;

/**
 * Graph SDK 1.x 的 Microsoft\Graph\Exception\GraphException
 * 在 SDK 2.x 中已被移除，此处保留同名异常以兼容既有代码。
 */
class GraphException extends \Exception
{
}
