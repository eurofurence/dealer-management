<?php

namespace App\Controller\Admin\Filter;

use App\Entity\Dealer;
use App\Enum\DealershipRoleEnum;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Filter\FilterInterface;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FieldDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\FilterDataDto;
use EasyCorp\Bundle\EasyAdminBundle\Filter\FilterTrait;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

/**
 * Custom filter specific to the Role of a Dealer.
 *
 * Only applicable to the Dealer entity, as this implements the custom logic behind: @see Dealer::getRole()
 */
class DealerDealershipRoleFilter implements FilterInterface
{
    use FilterTrait;

    public static function new(): self
    {
        return new self()
            ->setProperty('role') // Also creates default "Role" label
            ->setFilterFqcn(__CLASS__)
            ->setFormType(ChoiceType::class)
            ->setFormTypeOption('choices', array_filter(
                DealershipRoleEnum::getTranslatedChoices(), fn ($e) => in_array($e, [
                    DealershipRoleEnum::MainDealer, DealershipRoleEnum::ShareDealer, DealershipRoleEnum::Unassigned,
                ])))
            ->setFormTypeOption('mapped', false)
        ;
    }

    public function apply(QueryBuilder $queryBuilder, FilterDataDto $filterDataDto, ?FieldDto $fieldDto, EntityDto $entityDto): void
    {
        /** @var DealershipRoleEnum $value */
        $value = $filterDataDto->getValue();

        switch ($value) {
            case DealershipRoleEnum::MainDealer:
                $queryBuilder->leftJoin(sprintf('%s.mainOfDealership', $filterDataDto->getEntityAlias()), 'md')
                    ->andWhere('md.id IS NOT NULL');
                break;
            case DealershipRoleEnum::ShareDealer:
                $queryBuilder->andWhere(sprintf('%s.shareOfDealership IS NOT NULL', $filterDataDto->getEntityAlias()));
                break;
            case DealershipRoleEnum::Unassigned:
                $queryBuilder
                    ->andWhere(sprintf('%s.shareOfDealership IS NULL', $filterDataDto->getEntityAlias()))
                    ->leftJoin(sprintf('%s.mainOfDealership', $filterDataDto->getEntityAlias()), 'md')
                    ->andWhere('md.id IS NULL')
                ;
                break;
                // DealershipRoleEnum::Assistant cannot apply to Dealer
        }
    }
}
