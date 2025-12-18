<x-layout>
    
    <main class="container">
        <section class="row justify-content-center">
            <article class="col-12 text-center mb-5">
                <h1 class="display-1">Contattaci</h1>
                
            </article>
            <article class="col-12 col-md-8">
                <form action="{{route('send_email')}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Nome</label>
                        <input type="text" class="form-control" id="username" aria-describedby="emailHelp" name="username">
                        
                    </div>
                    <div class="mb-3">
                        <label for="user_email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="user_email" aria-describedby="emailHelp" name="email">
                        
                    </div>
                    <div class="mb-3">
                        <label for="user_messagge" class="form-label">Messaggio</label>
                        <textarea class="form-control" cols="30" row="10" id="user_message" name="body"></textarea>
                        
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </article>
        </section>
    </main>
    
</x-layout>