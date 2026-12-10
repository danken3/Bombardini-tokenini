<?php

namespace App\Form;

use App\Entity\City;
use App\Entity\Forecast;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\Autocomplete\Form\AsEntityAutocompleteField;

class ForecastType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('forecastDate')
            ->add('temperature')
            ->add('windSpeed')
            ->add('precipitation')
            ->add('pollenLevel')
            ->add('city', CityAutocompleteField::class, [
                'class' => City::class,
                'choice_label' => 'name',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Forecast::class,
        ]);
    }
}

#[AsEntityAutocompleteField]
class CityAutocompleteField extends AbstractType
{
    public function getParent(): string
    {
        return EntityType::class;
    }
}
