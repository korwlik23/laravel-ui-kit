<?php

namespace Korwlik23\UiKit\Tests\Feature;

use Korwlik23\UiKit\Tests\TestCase;

class AiComponentsTest extends TestCase
{
    public function test_ai_components_are_rendered_in_the_showcase(): void
    {
        $response = $this->get('/ui-component')->assertOk();

        foreach ([
            'attachment',
            'bubble',
            'message',
            'message-scroller',
            'marker',
            'questionnaire',
            'trace',
            'code-block',
            'direction',
        ] as $component) {
            $response->assertSee('data-ui-component="'.$component.'"', false);
        }
    }

    public function test_message_scroller_exposes_log_region_and_jump_control(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('role="log"', false)
            ->assertSee('aria-live="polite"', false)
            ->assertSee('role="region"', false)
            ->assertSee('data-slot="message-scroller-button"', false);
    }

    public function test_attachments_expose_labelled_remove_actions_and_states(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('aria-label="'.__('ui-kit::showcase.ui_attachment_remove').'"', false)
            ->assertSee('role="group"', false)
            ->assertSee('data-state="uploading"', false)
            ->assertSee('aria-busy="true"', false)
            ->assertSee('data-state="error"', false);
    }

    public function test_bubbles_and_messages_render_both_senders(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('data-slot="bubble"', false)
            ->assertSee('data-align="end"', false)
            ->assertSee('data-align="start"', false)
            ->assertSee('data-slot="message-avatar"', false)
            ->assertSee('data-slot="message-footer"', false);
    }

    public function test_questionnaire_exposes_fieldsets_radio_groups_progress_and_errors(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('<fieldset', false)
            ->assertSee('role="radiogroup"', false)
            ->assertSee('role="progressbar"', false)
            ->assertSee('aria-valuemax="3"', false)
            ->assertSee('role="alert"', false);
    }

    public function test_trace_collapsible_exposes_expanded_state_and_status_rows(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('aria-expanded', false)
            ->assertSee('aria-controls="trace-', false)
            ->assertSee('data-status="running"', false)
            ->assertSee('data-status="error"', false)
            ->assertSee('data-status="pending"', false);
    }

    public function test_marker_status_is_announced_politely(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('data-variant="separator"', false)
            ->assertSee('role="status"', false);
    }

    public function test_code_block_renders_pre_code_with_copy_feedback_region(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('data-slot="code-block-content"', false)
            ->assertSee('<pre', false)
            ->assertSee('<code>', false)
            ->assertSee('data-slot="code-block-header"', false)
            ->assertSee('aria-live="polite"', false);
    }

    public function test_direction_wrapper_sets_rtl_and_ltr_on_its_root(): void
    {
        $this->get('/ui-component')
            ->assertOk()
            ->assertSee('data-slot="direction"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('dir="ltr"', false);
    }
}
