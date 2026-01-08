<article
    {{ $attributes->class([
        'gu-kb-article',
        'prose dark:prose-invert max-w-none',
        'prose-headings:font-semibold prose-headings:text-gray-900 dark:prose-headings:text-white',
        'prose-p:text-gray-600 dark:prose-p:text-gray-400',
        'prose-a:text-primary-600 dark:prose-a:text-primary-400',
        'prose-code:text-gray-900 dark:prose-code:text-gray-100',
        'prose-pre:bg-gray-950 dark:prose-pre:bg-gray-900',
        '[&_ul]:list-[revert] [&_ol]:list-[revert] [&_ul]:ml-4 [&_ol]:ml-4',
    ]) }}
    x-ignore
    ax-load
    ax-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('anchors-component', 'guava/filament-knowledge-base') }}"
    x-data="anchorsComponent()"
>
    {{ $slot }}
</article>
