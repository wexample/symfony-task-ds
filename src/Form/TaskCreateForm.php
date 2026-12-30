<?php

namespace Wexample\SymfonyTaskDs\Form;

use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Wexample\SymfonyForms\Form\AbstractForm;
use Wexample\SymfonyForms\Form\Type\TextareaInputType;
use Wexample\SymfonyForms\Form\Type\TextInputType;

/**
 * What is asked to open a task: what it is about, and what there is to know of
 * it when a title does not say it all. What it is a task of, and how it is
 * kept, is its processor's, which the application writes.
 */
class TaskCreateForm extends AbstractForm
{
    public const string FIELD_TITLE = 'title';

    public const string FIELD_BODY = 'body';

    public function buildForm(
        FormBuilderInterface $builder,
        array $options
    ): void {
        $builder
            ->add(self::FIELD_TITLE, TextInputType::class, [
                self::FIELD_OPTION_NAME_LABEL => true,
                self::FIELD_OPTION_NAME_REQUIRED => true,
                'constraints' => [new NotBlank(), new Length(max: 255)],
            ])
            ->add(self::FIELD_BODY, TextareaInputType::class, [
                self::FIELD_OPTION_NAME_LABEL => true,
                self::FIELD_OPTION_NAME_REQUIRED => false,
                'rows' => 5,
                'max_rows' => 20,
                'auto_resize' => true,
            ]);

        $this->builderAddSubmit($builder);
    }
}
