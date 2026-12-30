<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */

namespace Ibexa\Tests\Solr\SetupFactory;

use Ibexa\Bundle\Solr\DependencyInjection\IbexaSolrExtension;
use Ibexa\Contracts\Core\Persistence\Content\Handler;
use Ibexa\Contracts\Core\Repository\Repository;
use Ibexa\Contracts\Core\Search\Content\IndexerGateway;
use Ibexa\Contracts\Core\Test\Repository\SetupFactory\Legacy as CoreLegacySetupFactory;
use Ibexa\Core\Base\Container\Compiler\Search\AggregateFieldValueMapperPass;
use Ibexa\Core\Base\Container\Compiler\Search\FieldRegistryPass;
use Ibexa\Core\Base\ServiceContainer;
use Ibexa\Core\Search\Legacy\Content\IndexerGateway as LegacyIndexerGateway;
use Ibexa\Solr\Container\Compiler;
use Ibexa\Solr\Gateway\UpdateSerializerInterface;
use Ibexa\Solr\Handler as SolrSearchHandler;
use Ibexa\Solr\Test\SolrTestContainerBuilder;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Used to setup the infrastructure for Repository Public API integration tests,
 * based on Repository with Legacy Storage Engine implementation.
 */
class LegacySetupFactory extends CoreLegacySetupFactory
{
    public const array CONFIGURATION_FILES_MAP = SolrTestContainerBuilder::CONFIGURATION_FILES_MAP;

    private const int INDEXED_AT_ONCE = 1000;

    private readonly SolrTestContainerBuilder $containerBuilder;

    public function __construct()
    {
        parent::__construct();

        $this->containerBuilder = new SolrTestContainerBuilder();
    }

    /**
     * Returns a configured repository for testing.
     */
    #[\Override]
    public function getRepository(bool $initializeFromScratch = true): Repository
    {
        // Load repository first so all initialization steps are done
        $repository = parent::getRepository($initializeFromScratch);

        if ($initializeFromScratch) {
            $this->indexAll();
        }

        return $repository;
    }

    /**
     * @throws \Exception
     */
    #[\Override]
    protected function externalBuildContainer(ContainerBuilder $containerBuilder): void
    {
        parent::externalBuildContainer($containerBuilder);

        $this->loadSolrSettings($containerBuilder);
    }

    protected function loadSolrSettings(ContainerBuilder $containerBuilder): void
    {
        $this->containerBuilder->loadSolrSettings($containerBuilder);

        $containerBuilder->addCompilerPass(new Compiler\FieldMapperPass\BlockFieldMapperPass());
        $containerBuilder->addCompilerPass(new Compiler\FieldMapperPass\BlockTranslationFieldMapperPass());
        $containerBuilder->addCompilerPass(new Compiler\FieldMapperPass\ContentFieldMapperPass());
        $containerBuilder->addCompilerPass(new Compiler\FieldMapperPass\ContentTranslationFieldMapperPass());
        $containerBuilder->addCompilerPass(new Compiler\FieldMapperPass\LocationFieldMapperPass());
        $containerBuilder->addCompilerPass(new Compiler\EndpointRegistryPass());
        $containerBuilder->addCompilerPass(new AggregateFieldValueMapperPass());
        $containerBuilder->addCompilerPass(new FieldRegistryPass());

        $containerBuilder
            ->registerForAutoconfiguration(UpdateSerializerInterface::class)
            ->addTag(IbexaSolrExtension::GATEWAY_UPDATE_SERIALIZER_TAG);

        $containerBuilder->setParameter('ibexa.solr.version', getenv('SOLR_VERSION'));

        $this->configureSymfonyHttpClient($containerBuilder);
    }

    private function getPersistenceContentHandler(
        ServiceContainer $serviceContainer
    ): Handler {
        /** @var Handler $contentHandler */
        $contentHandler = $serviceContainer->get(Handler::class);

        return $contentHandler;
    }

    private function getSearchHandler(ServiceContainer $serviceContainer): SolrSearchHandler
    {
        /** @var SolrSearchHandler $searchHandler */
        $searchHandler = $serviceContainer->get(SolrSearchHandler::class);

        return $searchHandler;
    }

    /**
     * Lists the content to index as the command "ibexa:reindex" does, on every database.
     */
    private function getIndexerGateway(ServiceContainer $serviceContainer): IndexerGateway
    {
        /** @var IndexerGateway $gateway */
        $gateway = $serviceContainer->get(LegacyIndexerGateway::class);

        return $gateway;
    }

    /**
     * Indexes all Content objects.
     */
    protected function indexAll(): void
    {
        $serviceContainer = $this->getServiceContainer();
        $contentHandler = $this->getPersistenceContentHandler($serviceContainer);
        $searchHandler = $this->getSearchHandler($serviceContainer);
        $gateway = $this->getIndexerGateway($serviceContainer);

        $searchHandler->purgeIndex();
        foreach ($gateway->getAllContent(self::INDEXED_AT_ONCE) as $contentIds) {
            $searchHandler->bulkIndexContent($contentHandler->loadContentList(array_map('intval', $contentIds)));
        }
        $searchHandler->commit();
    }

    protected function getTestConfigurationFile(): string
    {
        return $this->containerBuilder->getTestConfigurationFile();
    }

    private function configureSymfonyHttpClient(ContainerBuilder $containerBuilder): void
    {
        $containerBuilder->setDefinition(
            'http_client',
            (new Definition(HttpClientInterface::class))->setFactory([HttpClient::class, 'create'])
        );
    }
}
