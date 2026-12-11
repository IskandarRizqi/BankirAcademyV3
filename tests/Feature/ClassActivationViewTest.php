<?php

namespace Tests\Feature;

use Tests\TestCase;

class ClassActivationViewTest extends TestCase
{
    public function test_activation_confirmation_uses_the_loaded_sweetalert2_api(): void
    {
        $view = file_get_contents(resource_path('views/backend/classes/classes.blade.php'));
        $activationHandler = strstr($view, 'function activedClasses(');
        $activationHandler = strstr($activationHandler, 'function deleteClasses(', true);

        $this->assertIsString($activationHandler);
        $this->assertStringContainsString('Swal.fire({', $activationHandler);
        $this->assertStringContainsString('result.isConfirmed', $activationHandler);
        $this->assertStringContainsString('window.location.assign(', $activationHandler);
        $this->assertStringNotContainsString('swal({', $activationHandler);
    }
}
