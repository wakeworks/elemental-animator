<?php

namespace WakeWorks\ElementalAnimator\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\NumericField;
use SilverStripe\View\Requirements;

class BaseElementExtension extends Extension
{
    private static array $db = [
        'Animation' => 'Varchar(255)',
        'AnimationDuration' => 'Varchar(255)',
        'AnimationDelay' => 'Varchar(255)'
    ];

    protected function updateCMSFields(FieldList $fields): void
    {
        $animations = [
            'fadeIn',
            'fadeInUp',
            'fadeInDown',
            'fadeInLeft',
            'fadeInRight'
        ];

        if ($this->getOwner()->config()->get('animated')) {
            $fields->addFieldsToTab('Root.Settings', [
                DropdownField::create('Animation', 'Animation', $animations)
                    ->setEmptyString('keine'),
                NumericField::create('AnimationDuration', 'Animationsdauer in Milisekunden (Standard: 1000)'),
                NumericField::create('AnimationDelay', 'Animationsverzögerung in Milisekunden (Standard: 0)'),
            ]);
        } else {
            $fields->removeByName(['Animation', 'AnimationDuration', 'AnimationDelay']);
        }
    }

    // gets called in forTemplate, can be used to inject Requirements
    protected function updateRenderTemplates($templates, $suffix): void
    {
        Requirements::css('wakeworks/elemental-animator:client/dist/css/animator.css');
        Requirements::javascript('wakeworks/elemental-animator:client/dist/js/animator.js');
    }
}
