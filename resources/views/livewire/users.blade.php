 <div>
     <input type="text" wire:model.live="search">
     <ul>
         @foreach ($products as $product)
             <li>{{ $product['name'] }}</li>
         @endforeach
     </ul>
 </div>
