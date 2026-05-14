<x-app-layout>
    <x-slot name="header">
	    <div class="flex justify-between items-center">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
				{{ __('Gelir-Xerc Sistemi') }}
			</h2>
			<button onclick="toggleDarkMode()"
					class="bg-black text-white px-4 py-2 rounded">
					Dark Mode
			</button>
		</div>	
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 relative z-50">
                
                <h3 class="text-lg font-bold mb-4 text-black">Yeni Əməliyyat Əlavə Et</h3>
				
				<!--Istifadeci melumat daxil etmekden evvel balansi burda gorur-->
				<div class="grid grid-cols-2 gap-4 mb-6">
					<div class="p-3 bg-white border border-green-200 rounded-lg shadow-sm">
						<p class="text-xs text-gray-500 uppercase font-bold">Umumi gelir</p>
						<p class="text-lg font-bold text-green-600">+ {{ $totalIncome }} AZN</p>
					</div>
					<div class="p-3 bg-white border border-red-200 rounded-lg shadow-sm text-center">
						<p class="text-xs text-gray-500 uppercase font-bold">Umumi xerc</p>
						<p class="text-lg font-bold text-red-600">-{{ $totalExpense }} AZN</p>
					</div>
                </div>
                <form action="{{ route('finance.store') }}" method="POST" class="mb-8 flex gap-4">
                    @csrf
                    <input type="text" name="description" list="desc-options" placeholder="Tesvir" class="border p-2 rounded w-full text-black" required>
					
					<datalist id ="desc-options">
						<option value="Ayliq teqaud">
						<option value="Market alis-verisi">
						<option value="Neqliyyat xercleri">
						<option value="ADNSU yemekxana">
						<option value="Internet odenisi">
					</datalist>	
                    <input type="number" step="0.01" name="amount" placeholder="Məbləğ" class="border p-2 rounded text-black" required>
                    
                    <select name="type" class="border p-2 rounded text-black">
                        <option value="income">Gəlir (+)</option>
                        <option value="expense">Xərc (-)</option>
                    </select>
                    
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-bold">
                        Əlavə Et
                    </button>
                </form>
				<h2>Mənim Gəlir və Xərclərim</h2>
				<table class="w-full mt-4 border">
				<thead>
					<tr>
						<th class="p-2 border">Təsvir</th>
						<th class="p-2 border">Məbləğ</th>
						<th class="p-2 border">Növ</th>
						<th class="p-2 border">Tarix</th>
					</tr>
				</thead>
				<tbody>
					@foreach($data as $transaction)
					<tr class="border-b text-black">
						<td class="p-2 border">{{ $transaction->description }}</td>
						<td class="p-2 border">{{ $transaction->amount }} AZN</td>
						<td class="p-2 border {{ $transaction->type }}">
							{{ $transaction->type == 'income' ? 'Gəlir' : 'Xərc' }}
						</td>
						<td class="p-2 border">{{ $transaction->created_at->format('d.m.Y') }}</td>
					</tr>
					@endforeach
				</tbody>
				</table>

                <hr class="my-6">

                <h3 class="text-lg font-bold mb-4 text-black">Son Əməliyyatlar</h3>
                <table class="min-w-full border text-black bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border text-left">Başlıq</th>
                            <th class="p-3 border text-left">Məbləğ</th>
                            <th class="p-3 border text-left">Növ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 border">{{ $item->description
							}}</td>
                            <td class="p-3 border font-bold {{ $item->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $item->type == 'income' ? '+' : '-' }}{{ $item->amount }} AZN
                            </td>
                            <td class="p-3 border">
                                {{ $item->type == 'income' ? 'Gəlir' : 'Xərc' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
	<script>
	function toggleDarkMode(){
		
	document.body.classList.toggle("dark-mode");
	}
	</script>
	
	<style>
	
	body.dark-mode {
		background-color: #121212;
		color: white;
	}
	
	body.dark-mode .bg-white {
		background-color: #1e1e1e !important;
	}
	
	body.dark-mode .text-black,
	body.dark-mode .text.grey-800 {
		color: white !important;
	}
	
	body.dark-mode input,
	body.darkmode select {
		background-color: #2b2b2b;
		color: white;
		border: 1 px solid #555;
	}
	
	body.dark-mode table {
		color: white;
	}
	
	body {
		transition:0.3s;
	}
	</style>
</x-app-layout>