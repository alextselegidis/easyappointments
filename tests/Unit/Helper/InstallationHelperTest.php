<?php
/**
 * @package EasyAppointments
 * @subpackage Tests
 */

namespace Tests\Unit\Helper;

use Tests\TestCase;

class InstallationHelperTest extends TestCase
{
    protected function tearDown(): void
    {
        $GLOBALS['ea_test_users_table_exists'] = false;
        $GLOBALS['ea_test_users_count'] = 0;

        parent::tearDown();
    }

    public function testIsAppInstalledReturnsFalseWhenUsersTableDoesNotExist(): void
    {
        $GLOBALS['ea_test_users_table_exists'] = false;
        $GLOBALS['ea_test_users_count'] = 1;

        $this->assertFalse(is_app_installed());
    }

    public function testIsAppInstalledReturnsFalseWhenUsersTableIsEmpty(): void
    {
        $GLOBALS['ea_test_users_table_exists'] = true;
        $GLOBALS['ea_test_users_count'] = 0;

        $this->assertFalse(is_app_installed());
    }

    public function testIsAppInstalledReturnsTrueWhenUserExists(): void
    {
        $GLOBALS['ea_test_users_table_exists'] = true;
        $GLOBALS['ea_test_users_count'] = 1;

        $this->assertTrue(is_app_installed());
    }
}
