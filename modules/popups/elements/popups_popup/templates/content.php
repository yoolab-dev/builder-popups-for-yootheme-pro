<?php

/**
 * @var array<int, object> $children
 * @var YOOtheme\Builder   $builder
 */

echo $builder->render($children); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML of YOOtheme's own elements, which escape their fields
