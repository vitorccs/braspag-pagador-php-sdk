<?php

namespace Braspag\Test\Builders\Pagador;

use Braspag\Builders\Pagador\CustomerBuilder;
use Braspag\Entities\Pagador\Customer;
use Braspag\Exceptions\BraspagBuilderException;
use Braspag\Helpers\CpfCnpjHelper;
use Braspag\Test\Shared\EntityDataProviders;
use Braspag\Test\Shared\FakerHelper;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CustomerBuilderTest extends TestCase
{
    use EntityDataProviders;

    #[DataProvider('validCustomerData')]
    public function test_create_customer(array $properties)
    {
        $customer = CustomerBuilder::create($properties['Name'])
            ->setIdentity($properties['Identity'])
            ->setEmail($properties['Email'])
            ->setBirthdate($properties['Birthdate'])
            ->setIpAddress($properties['IpAddress'])
            ->get();

        $objCustomer = $this->fillObject(
            new Customer($properties['Name']),
            $properties
        );
        $objCustomer->Identity = CpfCnpjHelper::unmask($objCustomer->Identity);

        $this->assertEquals($customer, $objCustomer);
    }

    #[DataProvider('invalidName')]
    public function test_create_invalid_name(string $name)
    {
        $this->expectException(BraspagBuilderException::class);

        CustomerBuilder::create($name);
    }

    #[DataProvider('invalidEmail')]
    public function test_create_invalid_email(string $mail)
    {
        $this->expectException(BraspagBuilderException::class);

        $name = $this->validCustomerData()['valid'][0]['Name'];

        CustomerBuilder::create($name)
            ->setEmail($mail);
    }

    #[DataProvider('invalidCpf')]
    public function test_create_invalid_cpf(string $cpf)
    {
        $this->expectException(BraspagBuilderException::class);

        $name = $this->validCustomerData()['valid'][0]['Name'];

        CustomerBuilder::create($name)
            ->setIdentity($cpf);
    }

    #[DataProvider('invalidCnpj')]
    public function test_create_invalid_cnpj(string $cnpj)
    {
        $this->expectException(BraspagBuilderException::class);

        $name = $this->validCustomerData()['valid'][0]['Name'];

        CustomerBuilder::create($name)
            ->setIdentity($cnpj);
    }

    #[DataProvider('emptyIdentity')]
    public function test_create_empty_identity(?string $identity)
    {
        $name = $this->validCustomerData()['valid'][0]['Name'];

        $customer = CustomerBuilder::create($name)
            ->setIdentity($identity)
            ->get();

        $this->assertNull($customer->Identity);
        $this->assertNull($customer->IdentityType);
    }

    #[DataProvider('emptyEmail')]
    public function test_create_empty_email(?string $email)
    {
        $name = $this->validCustomerData()['valid'][0]['Name'];

        $customer = CustomerBuilder::create($name)
            ->setEmail($email)
            ->get();

        $this->assertNull($customer->Email);
    }

    public static function emptyIdentity(): array
    {
        return [
            'null' => [null],
            'empty' => [''],
            'whitespace' => ['   '],
            'punctuation only' => ['...-/'],
        ];
    }

    public static function emptyEmail(): array
    {
        return [
            'null' => [null],
            'empty' => [''],
            'whitespace' => ['   '],
        ];
    }

    public static function invalidName(): array
    {
        return [
            'empty' => ['']
        ];
    }

    public static function invalidEmail(): array
    {
        return [
            'test' => ['test'],
            'test@test' => ['test@test'],
            'testtest.com' => ['testtest.com']
        ];
    }

    public static function invalidCpf(): array
    {
        $cpf = FakerHelper::get()->cpf(false);
        $lastDigit = substr($cpf, -1);
        $invalidCpf = $lastDigit < 9 ? $cpf + 1 : $cpf - 1;

        return [
            'invalid cpf' => ['000.000.000-00'],
            'invalid cpf digit' => ["$invalidCpf"]
        ];
    }

    public static function invalidCnpj(): array
    {
        $cnpj = FakerHelper::get()->cnpj(false);
        $lastDigit = substr($cnpj, -1);
        $invalidCnpj = $lastDigit < 9 ? $cnpj + 1 : $cnpj - 1;

        return [
            'invalid cnpj' => ['00.000.000/0000-00'],
            'invalid cnpj digit' => ["$invalidCnpj"]
        ];
    }
}
