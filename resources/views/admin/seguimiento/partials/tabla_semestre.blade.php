<div class="table-responsive">
    <table class="table table-bordered table-sm table-hover" style="font-size: 0.8rem;">
        <thead class="thead-light text-center">
            <tr>
                <th style="width: 80px;">Mes</th>
                <th style="width: 90px;" title="Precio por Unidad">Precio ($)</th>
                <th title="Ingresar Consumo Real">Real ({{ $meses->first()->unidad ?? 'Unid' }})</th>
                <th>Real ($)</th>
                <th title="Línea Base Energética (Meta)">LBEn (Meta)</th>
                <th>LBEn ($)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($meses as $item)
            @php
                $bgClass = '';
                // Semáforo solo visual si hay datos
                if($item->lben_consumo > 0 && $item->consumo_real > 0) {
                    $bgClass = ($item->consumo_real > $item->lben_consumo) ? 'text-danger font-weight-bold' : 'text-success font-weight-bold';
                }
            @endphp
            <tr>
                <td class="font-weight-bold align-middle">{{ $item->mes_nombre }}</td>
                
                <!-- Input Precio Unitario -->
                <td class="p-0 align-middle">
                    <input type="number" step="0.0001" 
                           name="data[{{ $item->id }}][precio_unitario]" 
                           value="{{ $item->precio_unitario }}" 
                           class="form-control form-control-sm border-0 text-center text-primary font-weight-bold"
                           style="height: 30px;"
                           placeholder="0.00">
                </td>

                <!-- Input Consumo Real (AHORA EDITABLE) -->
                <td class="p-0 align-middle">
                    <input type="number" step="0.01"
                           name="data[{{ $item->id }}][consumo_real]"
                           value="{{ $item->consumo_real > 0 ? $item->consumo_real : '' }}"
                           class="form-control form-control-sm border-0 text-center {{ $bgClass }}"
                           style="height: 30px;"
                           placeholder="0">
                </td>

                <!-- Costo Real (Calculado, solo lectura) -->
                <td class="text-right align-middle text-dark bg-light">
                    ${{ number_format($item->costo_real, 0) }}
                </td>

                <!-- LBEn Consumo (Editable) -->
                <td class="p-0 align-middle">
                     <input type="number" step="0.01" 
                           name="data[{{ $item->id }}][lben_consumo]" 
                           value="{{ number_format($item->lben_consumo, 2, '.', '') }}" 
                           class="form-control form-control-sm border-0 text-center text-gray-600"
                           style="height: 30px; font-size: 0.75rem;"
                           placeholder="0">
                </td>

                <!-- Costo Meta (Solo lectura) -->
                <td class="text-right align-middle text-gray-500 bg-light">
                    ${{ number_format($item->lben_costo, 0) }}
                </td>
            </tr>
            @endforeach
            
            <tr class="bg-gray-200 font-weight-bold">
                <td>TOTAL</td>
                <td>-</td>
                <td class="text-center">{{ number_format($meses->sum('consumo_real'), 0) }}</td>
                <td class="text-right">${{ number_format($meses->sum('costo_real'), 0) }}</td>
                <td class="text-center">{{ number_format($meses->sum('lben_consumo'), 0) }}</td>
                <td class="text-right">${{ number_format($meses->sum('lben_costo'), 0) }}</td>
            </tr>
        </tbody>
    </table>
</div>