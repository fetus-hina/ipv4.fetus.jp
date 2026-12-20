<?php

/**
 * @copyright Copyright (C) 2022-2026 AIZAWA Hina
 * @license https://github.com/fetus-hina/ipv4.fetus.jp/blob/master/LICENSE MIT
 * @author AIZAWA Hina <hina@fetus.jp>
 */

declare(strict_types=1);

namespace app\widgets;

use Closure;
use Yii;
use app\assets\TooltipAsset;
use app\helpers\TypeHelper;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

use function is_string;

final class Tooltip extends Widget
{
    public const PLACEMENT_BOTTOM = 'bottom';
    public const PLACEMENT_LEFT = 'left';
    public const PLACEMENT_RIGHT = 'right';
    public const PLACEMENT_TOP = 'top';

    public mixed $content = '';

    public Closure|array|string $format = 'raw';

    public string $title = '';

    public bool $titleIsHtml = false;

    /**
     * @var self::PLACEMENT_* $placement
     */
    public $placement = self::PLACEMENT_BOTTOM;

    /**
     * @var array<string, string|array<string, string>> $options
     */
    public array $options = [
        'tag' => 'span',
    ];

    public function run(): string
    {
        TooltipAsset::register($this->view);

        $options = $this->options;
        $tag = ArrayHelper::remove($options, 'tag');
        return Html::tag(
            is_string($tag) ? $tag : 'span',
            TypeHelper::shouldBeString(Yii::$app->formatter->format($this->content, $this->format)),
            ArrayHelper::merge(
                $options,
                [
                    'data' => [
                        'bs-html' => $this->titleIsHtml ? 'true' : false,
                        'bs-placement' => $this->placement,
                        'bs-toggle' => 'tooltip',
                    ],
                    'title' => $this->title,
                ],
            ),
        );
    }
}
