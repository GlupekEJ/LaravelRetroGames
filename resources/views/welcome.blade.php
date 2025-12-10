<x-layout>
    <section>
    <h1 class="text-3xl text-blue-500 font-bold text-center">
        Retrogameland
    </h1>
    <p class="text-center">By retro gamers, for retro gamers</p>
 </section> 
    <section class="text-center pt-6">


            <h1 class="font-bold text-2xl text-blue-500">Search games</h1>





            <x-forms.form  action="/search">
                <x-forms.input :label="false" name="search" placeholder="Search"/>
                <x-forms.button>Search</x-forms.button> 
            </x-forms.form>


        </section>  
    <section class="my-8">
       
        <h2 class="text-2xl text-blue-500 font-bold text-center mb-5 "> Recent games</h2>
           <div class="flex justify-center">
        <div class="grid grid-cols-2 space-between mobile:grid-cols-2  sm:grid-cols-2  md:grid-cols-3 lg:grid-cols-4 rounded-xl  border-1 border-gray-500 w-300 items-center justify-center px-1" >
           @foreach ($products as $product)
                <x-product-card :$product />
           @endforeach
            </div>
        </div>

    </section>
    
</x-layout>