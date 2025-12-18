<x-layout>
    
    <main class="container">
        <section class="row">
            <article class="col-12 text-center mb-5">
                @if (session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
                @endif
                <h1 class="display-1">Benvenuto nella Homepage</h1>
                
            </article>
        </section>
    </main>
    
</x-layout>