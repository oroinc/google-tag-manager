<?php

declare(strict_types=1);

namespace Oro\Bundle\GoogleTagManagerBundle\Tests\Functional\ImportExport;

use Oro\Bundle\ConfigBundle\Tests\Functional\ImportExport\AbstractStoredShapeCoverageTestCase;
use Oro\Bundle\GoogleTagManagerBundle\Entity\GoogleTagManagerSettings;
use Oro\Bundle\IntegrationBundle\Entity\Channel;
use Oro\Bundle\OrganizationBundle\Entity\Organization;

/**
 * The field stores the identifier of an integration channel, and only a channel of this bundle's own
 * type is one it offers, so the measurement that walks every field cannot state a value for it.
 *
 * @dbIsolationPerTest
 */
class IntegrationStoredShapeCoverageTest extends AbstractStoredShapeCoverageTestCase
{
    private const CHANNEL_TYPE = 'oro_google_tag_manager';

    #[\Override]
    protected function storedShapes(): array
    {
        return ['oro_google_tag_manager.integration' => $this->createChannel()->getId()];
    }

    private function createChannel(): Channel
    {
        $transport = new GoogleTagManagerSettings();
        $transport->setContainerId('GTM-QA0001');

        $channel = new Channel();
        $channel->setType(self::CHANNEL_TYPE);
        $channel->setName('QA stored shape GTM');
        $channel->setEnabled(true);
        $channel->setTransport($transport);
        $channel->setOrganization($this->firstOrganization());

        $manager = self::getContainer()->get('doctrine')->getManagerForClass(Channel::class);
        $manager->persist($transport);
        $manager->persist($channel);
        $manager->flush();

        return $channel;
    }

    private function firstOrganization(): Organization
    {
        $organization = self::getContainer()->get('doctrine')
            ->getRepository(Organization::class)
            ->findOneBy([]);

        self::assertNotNull($organization, 'No organization to own the channel.');

        return $organization;
    }
}
