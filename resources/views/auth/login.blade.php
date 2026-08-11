<x-auth.layout title="Login Page">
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
                    <form method="POST" action="{{ route('loginAction') }}" class="flex flex-col gap-6">
                        @csrf
                        <x-ui.field-group>
                            <div class="flex flex-col items-center gap-2 text-center">
                                <h1 class="text-2xl font-bold">Login to your account</h1>
                                <p class="text-muted-foreground text-sm">
                                    Enter your email below to login to your account
                                </p>
                            </div>
                            <x-ui.field>
                                <x-ui.field-label for="email">Email<span
                                        class="text-destructive">*</span></x-ui.field-label>
                                <x-ui.input id="email" type="email" placeholder="m@example.com">
                                    <x-slot:leading><x-lucide-mail /></x-slot:leading>
                                </x-ui.input>
                            </x-ui.field>
                            <x-ui.field>
                                <div class="flex items-center">
                                    <x-ui.field-label for="password">Password<span
                                            class="text-destructive">*</span></x-ui.field-label>
                                    <a href="{{ route('forgot-password') }}"
                                        class="ml-auto text-sm underline-offset-4 hover:underline">
                                        Forgot your password?
                                    </a>
                                </div>
                                <x-ui.input id="password" type="password" placeholder="********">
                                    <x-slot:leading><x-lucide-lock /></x-slot:leading>
                                </x-ui.input>
                            </x-ui.field>
                            <x-ui.field orientation="horizontal">
                                <x-ui.checkbox id="field-terms" />
                                <x-ui.field-content>
                                    <x-ui.field-label for="field-terms">Remember me for 30 days</x-ui.field-label>
                                </x-ui.field-content>
                            </x-ui.field>
                            <x-ui.field>
                                <x-ui.button type="submit">Login</x-ui.button>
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
