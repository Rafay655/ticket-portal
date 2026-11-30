<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->index('tickets', 'tickets_requested_by_created_at_index', function (Blueprint $table) {
            $table->index(['requested_by', 'created_at'], 'tickets_requested_by_created_at_index');
        });
        $this->index('tickets', 'tickets_assigned_to_created_at_index', function (Blueprint $table) {
            $table->index(['assigned_to', 'created_at'], 'tickets_assigned_to_created_at_index');
        });
        $this->index('tickets', 'tickets_assigned_to_status_index', function (Blueprint $table) {
            $table->index(['assigned_to', 'status'], 'tickets_assigned_to_status_index');
        });
        $this->index('tickets', 'tickets_assigned_to_subtype_index', function (Blueprint $table) {
            $table->index(['assigned_to', 'ticketsubtype_id'], 'tickets_assigned_to_subtype_index');
        });
        $this->index('tickets', 'tickets_subtype_index', function (Blueprint $table) {
            $table->index('ticketsubtype_id', 'tickets_subtype_index');
        });
        $this->index('comments', 'comments_ticket_id_index', function (Blueprint $table) {
            $table->index('ticket_id', 'comments_ticket_id_index');
        });
        $this->index('ticket_feedback', 'ticket_feedback_ticket_id_index', function (Blueprint $table) {
            $table->index('ticket_id', 'ticket_feedback_ticket_id_index');
        });
        $this->index('ticket_timelines', 'ticket_timelines_ticket_id_index', function (Blueprint $table) {
            $table->index('ticket_id', 'ticket_timelines_ticket_id_index');
        });
        $this->index('employees', 'employees_report_to_index', function (Blueprint $table) {
            $table->index('report_to', 'employees_report_to_index');
        });
    }

    public function down(): void
    {
        foreach ([
            ['tickets', 'tickets_requested_by_created_at_index'],
            ['tickets', 'tickets_assigned_to_created_at_index'],
            ['tickets', 'tickets_assigned_to_status_index'],
            ['tickets', 'tickets_assigned_to_subtype_index'],
            ['tickets', 'tickets_subtype_index'],
            ['comments', 'comments_ticket_id_index'],
            ['ticket_feedback', 'ticket_feedback_ticket_id_index'],
            ['ticket_timelines', 'ticket_timelines_ticket_id_index'],
            ['employees', 'employees_report_to_index'],
        ] as [$table, $index]) {
            if (Schema::hasTable($table) && Schema::hasIndex($table, $index)) {
                Schema::table($table, function (Blueprint $blueprint) use ($index) {
                    $blueprint->dropIndex($index);
                });
            }
        }
    }

    private function index(string $table, string $index, callable $callback): void
    {
        if (Schema::hasTable($table) && !Schema::hasIndex($table, $index)) {
            Schema::table($table, $callback);
        }
    }
};
