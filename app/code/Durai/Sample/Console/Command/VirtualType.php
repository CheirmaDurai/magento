<?php
namespace Durai\Sample\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Durai\Sample\Example\VirtualType as ExampleVirtualType;

class VirtualType extends Command
{
    protected $virtualType;

    public function __construct(ExampleVirtualType $virtualType)
    {
        parent::__construct();
        $this->virtualType = $virtualType;
    }

    protected function configure(): void
    {
        $this->setName('example:virtual-type');
        $this->setDescription('Command to demonstrate virtual type usage.');

        parent::configure();
    }

    /**
     * Execute the command
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     *
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        #$output->writeln('<info>Success message.</info>');
        #$output->writeln('<comment>Some comment.</comment>');
        #$output->writeln('<error>Some error occurred.</error>');

        $output->writeln('Injected argument value: ' . $this->virtualType->getInjectedConstructorArgumentValue());

        return Command::SUCCESS;
    }
}
