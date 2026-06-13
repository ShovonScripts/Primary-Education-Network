<?php

namespace Tests\Unit\Models;

use App\Models\AuditLog;
use App\Models\Opinion;
use App\Models\User;
use Tests\TestCase;

class AuditLogModelTest extends TestCase
{
    public function test_audit_log_has_required_fillable_fields(): void
    {
        $user = $this->createMember();
        $log = AuditLog::create([
            'user_id' => $user->id,
            'event' => 'opinion.created',
            'auditable_type' => Opinion::class,
            'auditable_id' => 1,
            'old_values' => ['status' => 'draft'],
            'new_values' => ['status' => 'published'],
            'url' => '/admin/opinions/1',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
        ]);

        $this->assertModelExists($log);
        $this->assertEquals($user->id, $log->user_id);
        $this->assertEquals('opinion.created', $log->event);
    }

    public function test_audit_log_user_relationship(): void
    {
        $user = $this->createMember();
        $log = AuditLog::create([
            'user_id' => $user->id,
            'event' => 'test.event',
            'auditable_type' => Opinion::class,
            'auditable_id' => 1,
        ]);

        $this->assertInstanceOf(User::class, $log->user);
        $this->assertEquals($user->id, $log->user->id);
    }

    public function test_audit_log_morphs_to_auditable(): void
    {
        $user = $this->createMember();
        $opinion = \App\Models\Opinion::factory()->create(['user_id' => $user->id]);
        $log = AuditLog::create([
            'user_id' => $user->id,
            'event' => 'opinion.created',
            'auditable_type' => get_class($opinion),
            'auditable_id' => $opinion->id,
        ]);

        $this->assertInstanceOf(Opinion::class, $log->auditable);
        $this->assertEquals($opinion->id, $log->auditable->id);
    }
}
