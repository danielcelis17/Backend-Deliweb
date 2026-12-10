<x-app-layout>

    <div class="max-w-3xl mx-auto pt-12">
        <img class="w-full" src="https://template.canva.com/EAFiXhBTYTs/1/0/1600w-1IyfNuj3HWY.jpg" alt="">

        @if (session('niubiz'))

            @php
            
                $response = session('niubiz')['response'];

            @endphp

            <div class="p-4 mb-4 text-sm text-fg-success-strong rounded-base bg-success-soft mt-8" role="alert">
              
                <p class="mb-4">
                    {{ $response['dataMap']['ACTION_DESCRIPTION'] }}
                </p>

                <p>
                    <b>Numero de pedido:</b>
                    {{ $response['order']['purchaseNumber'] }}
                </p>

                <p>
                    <b>Fecha y hora del pedido:</b>
                    {{
                        now()->createFromFormat('ymdHis', $response['dateMap']['TRANSACTION_DATE'])->format('d-m-Y H:i:s')
                    }}
                </p>

                <p>
                    <b>Tarjeta:</b>
                    {{$response['dataMap']['CARD']}} ({{$response['dataMap']['BRAND']}})
                </p>

                <p>
                    <b>Importe:</b>
                    {{$response['order']['amount']}} {{$response['order']['currency']}}
                </p>

            </div>
            
        @endif
    </div>

</x-app-layout>