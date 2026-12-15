<?php

namespace App\Security\Voter;

use App\Entity\Dealer;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * @extends Voter<string, Dealer>
 */
final class DealerVoter extends Voter
{
    public const EDIT = 'DEALER_EDIT';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return $this->supportsType($subject) && $this->supportsAttribute($attribute);
    }

    public function supportsType(string $subjectType): bool
    {
        // https://symfony.com/doc/current/security/voters.html#improving-voter-performance
        return is_a($subjectType, Dealer::class, true);
    }

    public function supportsAttribute(string $attribute): bool
    {
        return in_array($attribute, [self::EDIT]);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        // if the user is anonymous, do not grant access
        if (!$user instanceof UserInterface) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        // ... (check conditions and return true to grant permission) ...
        switch ($attribute) {
            case self::EDIT:
                // logic to determine if the user can EDIT
                // return true or false
                break;
        }

        return false;
    }
}
