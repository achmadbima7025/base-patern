@extends('layouts.app')

@section('title', 'Components Demo')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Form Components Demo</h1>
            <p class="mt-2 text-gray-600">Showcase of all available form components with different states</p>
        </div>

        {{-- Input Components --}}
        <x-card title="Input Components">
            <div class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <x-form.input
                        name="demo_text"
                        label="Text Input"
                        placeholder="Enter text..."
                        hint="This is a helper text"
                    />

                    <x-form.input
                        name="demo_email"
                        type="email"
                        label="Email Input"
                        placeholder="user@example.com"
                        required
                    />

                    <x-form.input
                        name="demo_password"
                        type="password"
                        label="Password Input"
                        placeholder="Enter password"
                    />

                    <x-form.input
                        name="demo_disabled"
                        label="Disabled Input"
                        value="This is disabled"
                        disabled
                    />

                    <x-form.input
                        name="demo_error"
                        label="Input with Error"
                        value="Invalid value"
                        error="This field has an error"
                    />

                    <x-form.input
                        name="demo_number"
                        type="number"
                        label="Number Input"
                        placeholder="0"
                    />
                </div>
            </div>
        </x-card>

        {{-- Textarea --}}
        <x-card title="Textarea Component">
            <div class="grid gap-6 md:grid-cols-2">
                <x-form.textarea
                    name="demo_textarea"
                    label="Normal Textarea"
                    placeholder="Enter your message..."
                    rows="4"
                />

                <x-form.textarea
                    name="demo_textarea_error"
                    label="Textarea with Error"
                    error="This field is required"
                    rows="4"
                />
            </div>
        </x-card>

        {{-- Select --}}
        <x-card title="Select Component">
            <div class="grid gap-6 md:grid-cols-2">
                <x-form.select
                    name="demo_select"
                    label="Normal Select"
                    :options="['option1' => 'Option 1', 'option2' => 'Option 2', 'option3' => 'Option 3']"
                    placeholder="Choose an option"
                />

                <x-form.select
                    name="demo_select_error"
                    label="Select with Error"
                    :options="['option1' => 'Option 1', 'option2' => 'Option 2']"
                    error="Please select an option"
                />

                <x-form.select
                    name="demo_select_disabled"
                    label="Disabled Select"
                    :options="['option1' => 'Option 1']"
                    disabled
                />

                <x-form.select
                    name="demo_select_hint"
                    label="Select with Hint"
                    :options="['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large']"
                    hint="Choose your preferred size"
                />
            </div>
        </x-card>

        {{-- Checkbox --}}
        <x-card title="Checkbox Component">
            <div class="space-y-4">
                <x-form.checkbox
                    name="demo_checkbox1"
                    label="Simple Checkbox"
                />

                <x-form.checkbox
                    name="demo_checkbox2"
                    label="Checkbox with Hint"
                    hint="This is additional information about this option"
                />

                <x-form.checkbox
                    name="demo_checkbox3"
                    label="Checked Checkbox"
                    :checked="true"
                />

                <x-form.checkbox
                    name="demo_checkbox4"
                    label="Disabled Checkbox"
                    disabled
                />

                <x-form.checkbox
                    name="demo_checkbox5"
                    label="Checkbox with Error"
                    error="You must accept the terms"
                />
            </div>
        </x-card>

        {{-- Radio --}}
        <x-card title="Radio Component">
            <div class="space-y-6">
                <x-form.radio
                    name="demo_radio1"
                    label="Stacked Radio Buttons"
                    :options="['option1' => 'Option 1', 'option2' => 'Option 2', 'option3' => 'Option 3']"
                />

                <x-form.radio
                    name="demo_radio2"
                    label="Inline Radio Buttons"
                    :options="['yes' => 'Yes', 'no' => 'No', 'maybe' => 'Maybe']"
                    inline
                />

                <x-form.radio
                    name="demo_radio3"
                    label="Radio with Error"
                    :options="['option1' => 'Option 1', 'option2' => 'Option 2']"
                    error="Please select an option"
                />
            </div>
        </x-card>

        {{-- Buttons --}}
        <x-card title="Button Components">
            <div class="space-y-6">
                <div>
                    <h4 class="mb-3 text-sm font-semibold text-gray-700">Button Variants</h4>
                    <div class="flex flex-wrap gap-3">
                        <x-form.button variant="primary">Primary</x-form.button>
                        <x-form.button variant="secondary">Secondary</x-form.button>
                        <x-form.button variant="success">Success</x-form.button>
                        <x-form.button variant="danger">Danger</x-form.button>
                        <x-form.button variant="warning">Warning</x-form.button>
                        <x-form.button variant="info">Info</x-form.button>
                        <x-form.button variant="outline">Outline</x-form.button>
                        <x-form.button variant="ghost">Ghost</x-form.button>
                    </div>
                </div>

                <div>
                    <h4 class="mb-3 text-sm font-semibold text-gray-700">Button Sizes</h4>
                    <div class="flex flex-wrap items-center gap-3">
                        <x-form.button size="xs">Extra Small</x-form.button>
                        <x-form.button size="sm">Small</x-form.button>
                        <x-form.button size="md">Medium</x-form.button>
                        <x-form.button size="lg">Large</x-form.button>
                        <x-form.button size="xl">Extra Large</x-form.button>
                    </div>
                </div>

                <div>
                    <h4 class="mb-3 text-sm font-semibold text-gray-700">Button States</h4>
                    <div class="flex flex-wrap gap-3">
                        <x-form.button>Normal</x-form.button>
                        <x-form.button :loading="true">Loading</x-form.button>
                        <x-form.button :disabled="true">Disabled</x-form.button>
                    </div>
                </div>
            </div>
        </x-card>

        {{-- Complete Form Example --}}
        <x-card title="Complete Form Example">
            <form class="space-y-6">
                <div class="grid gap-6 md:grid-cols-2">
                    <x-form.input
                        name="full_name"
                        label="Full Name"
                        placeholder="John Doe"
                        required
                    />

                    <x-form.input
                        type="email"
                        name="email_address"
                        label="Email Address"
                        placeholder="john@example.com"
                        required
                    />
                </div>

                <x-form.select
                    name="country"
                    label="Country"
                    :options="['us' => 'United States', 'uk' => 'United Kingdom', 'ca' => 'Canada']"
                    placeholder="Select your country"
                    required
                />

                <x-form.textarea
                    name="message"
                    label="Message"
                    placeholder="Tell us about yourself..."
                    rows="5"
                    hint="Maximum 500 characters"
                />

                <x-form.radio
                    name="contact_preference"
                    label="Preferred Contact Method"
                    :options="['email' => 'Email', 'phone' => 'Phone', 'sms' => 'SMS']"
                    inline
                />

                <x-form.checkbox
                    name="newsletter"
                    label="Subscribe to newsletter"
                    hint="Receive updates about new features and promotions"
                />

                <x-form.checkbox
                    name="terms"
                    label="I agree to the Terms and Conditions"
                />

                <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
                    <x-form.button type="button" variant="outline">
                        Cancel
                    </x-form.button>
                    <x-form.button type="submit" variant="primary">
                        Submit Form
                    </x-form.button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
