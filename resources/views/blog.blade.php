<x-layout>
    <x-navbar>{{ $title }}</x-navbar>

    <x-container>
        <!--
Install the "flowbite-typography" NPM package to apply styles and format the article content:

URL: https://flowbite.com/docs/components/typography/
-->

        <main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
            <div class="flex justify-between px-4 mx-auto max-w-7xl ">
                <article
                    class="mx-auto w-full max-w-2xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                    <header class="mb-4 lg:mb-6 not-format">
                        <address class="flex items-center mb-6 not-italic">
                            <div class="inline-flex items-center mr-3 text-sm text-white dark:text-white">
                                <img class="mr-4 w-16 h-16 rounded-full"
                                    src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Jese Leos">
                                <div>
                                    <a href="#" rel="author"
                                        class="text-xl font-bold text-white dark:text-white">{{ $article->author }}</a>
                                    <p class="text-base text-white dark:text-white">Graphic Designer, educator &
                                        CEO Flowbite</p>
                                    <p class="text-base text-white dark:text-white"><time pubdate datetime="2022-02-08"
                                            title="February 8th, 2022">{{ $article->published_at }}</time></p>
                                </div>
                            </div>
                        </address>
                        <h1
                            class="mb-4 text-3xl font-extrabold leading-tight text-white lg:mb-6 lg:text-4xl dark:text-white">
                            {{ $article->title }}</h1>
                    </header>
                    <p class="lead text-white">{{ $article->body }}</p>
                    <a href="/blogs" class="block mt-10 hover:underline text-white">&laquo; Kembali...</a>
                </article>
            </div>
        </main>

    </x-container>
</x-layout>
