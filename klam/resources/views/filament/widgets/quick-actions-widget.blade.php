<x-filament-widgets::widget>
    <x-filament::section heading="Accesos rápidos" description="Tareas frecuentes de Klam Restaurant">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <x-filament::button
                tag="a"
                href="{{ $createMenuUrl }}"
                icon="heroicon-o-document-plus"
                color="primary"
                size="lg"
                class="w-full justify-center"
            >
                Nuevo menú (PDF)
            </x-filament::button>

            <x-filament::button
                tag="a"
                href="{{ $createBulletinUrl }}"
                icon="heroicon-o-newspaper"
                color="gray"
                size="lg"
                class="w-full justify-center"
            >
                Nueva noticia
            </x-filament::button>

            <x-filament::button
                tag="a"
                href="{{ $createSlideUrl }}"
                icon="heroicon-o-photo"
                color="gray"
                size="lg"
                class="w-full justify-center"
            >
                Nuevo slider
            </x-filament::button>

            <x-filament::button
                tag="a"
                href="{{ $siteUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                icon="heroicon-o-arrow-top-right-on-square"
                color="gray"
                outlined
                size="lg"
                class="w-full justify-center"
            >
                Ver web pública
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
