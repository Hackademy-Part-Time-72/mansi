<div>
    <div class="container d-flex align-items-center gap-3 justify-content-center mt-5">

        <button class="btn btn-danger" wire:click="decrement();">-</button>
        <span id="counter">{{ $count }}</span>
        <button class="btn btn-success" wire:click="increment();">+</button>
        <button class="btn btn-success" wire:click="incrementCustom(20);">+20</button>
        <button class="btn btn-success" wire:click="incrementDynamic;">Aggiungi Valore</button>
        <input wire:model.live="random" type="text" name="Inserisci Numero" id="">
    </div>
    <hr>
    <button class="btn btn-success" wire:click="showHide();">Mostra/Nascondi</button>

    <hr>
    @if ($status)
        <div class="container d-flex align-items-center gap-3 justify-content-center mt-5">
            <input wire:model.live="frase" type="text" name="Inserisci Frase" id="">

            <label for="">{{ $frase }}</label>
        </div>
    @endif
</div>
