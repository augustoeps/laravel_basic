
<x-layout>

    <h2>Currently Available Ninjas</h2>

    <ul>
        
        @foreach ($ninjas as $user)
        
            <li>   
                <x-card href="/augusto/{{$user["id"]}}">
                    <h3>{{ $user["name"]}}</h3>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-layout>
    
