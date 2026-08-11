<x-auth.layout title="Forgot Password">
    <div class="grid min-h-svh lg:grid-cols-2">
        <div class="flex flex-col gap-4 p-6 md:p-10">
            <div class="flex justify-center gap-2 md:justify-start">
                <a href="#" class="flex items-center gap-2 font-medium">
                    <div class="bg-primary text-primary-foreground flex size-6 items-center justify-center rounded-md">
                        <x-lucide-gallery-vertical-end class="size-4" />
                    </div>
                    Acme Inc.
                </a>
            </div>
            <div class="flex flex-1 items-center justify-center">
                <div class="w-full max-w-xs">
                    <form class="flex flex-col gap-6">
                        <x-ui.field-group>
                            <div class="flex flex-col items-center gap-1 text-center">
                                <h1 class="text-2xl font-bold">Forgot Password</h1>
                                <p class="text-muted-foreground text-sm">
                                    Please enter the email address associated with your account and we'll email you a
                                    link to reset your password.
                                </p>
                            </div>
                            <x-ui.field>
                                <x-ui.field-label for="email">Email<span
                                        class="text-destructive">*</span></x-ui.field-label>
                                <x-ui.input id="email" type="email" placeholder="m@example.com" required />
                            </x-ui.field>
                            <x-ui.field>
                                <x-ui.button type="submit">Send Reset Link</x-ui.button>
                            </x-ui.field>
                            <x-ui.field>
                                <x-ui.field-description class="text-center">
                                    <a href="{{ route('login') }}" class="underline underline-offset-4">Back to
                                        login</a>
                                </x-ui.field-description>
                            </x-ui.field>
                        </x-ui.field-group>
                    </form>
                </div>
            </div>
        </div>
        <div class="bg-muted relative hidden lg:block">
            <img src="https://images.unsplash.com/photo-1579546929518-9e396f3cc809?w=1200&q=80&auto=format&fit=crop"
                alt=""
                class="absolute inset-0 h-full w-full object-cover dark:brightness-[0.2] dark:grayscale" />
        </div>
    </div>
</x-auth.layout>
