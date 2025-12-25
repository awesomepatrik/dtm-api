{!! '<'.'?xml version="1.0"?>' !!}
<emner>
    @if(!empty($items))
        @foreach($items as $item)
        @php
            $i = 1;
        @endphp
        <emne>
            <emneid>{{ $item['id'] }}</emneid>
            <emnetype>{{ $item['maincategory'] }}</emnetype>
            <maerke>{!! $item['make'] !!}</maerke>
            <model>{{ $item['model'] }}</model>
            <opbygning/>
            <aksel>{{ $item['aksel'] }}</aksel>
            <stand/>
            <aargang>{{ $item['year'] }}</aargang>
            <regdato>{{ $item['regdate'] }}</regdato>
            <regnr>{{ $item['regnr'] }}</regnr>
            <synet/>
            <stelnr/>
            <refnr>{!! $item['refnr'] !!}</refnr>
            <pris>{{ $item['price'] }}</pris>
            <datoCreate>{{ $item['created'] }}</datoCreate>
            <datoLastEdit>{{ $item['updated'] }}</datoLastEdit>
            <saelger navn="{{ $item['saelger']['name'] }}" />
            <detaljer>
                @if( is_array($item['category']))
                    @foreach($item['category'] as $category)
                        <kategori navn="{{ $category['name'] }}">
                            <detalje/>
                        </kategori>
                    @endforeach
                @else
                    <kategori navn="{{ $item['category'] }}">
                        <detalje/>
                    </kategori>
                @endif

                @if(!empty($item['detaljer']))
                    @foreach($item['detaljer'] as $key1 => $detaljer)
                        <kategori navn="{{ $key1 }}">
                            @foreach($detaljer as $key2 => $d)
                                <detalje navn="{{ $key2 }}" value="{{ $d }}"></detalje>
                            @endforeach
                        </kategori>
                    @endforeach
                @endif
            </detaljer>
            <billeder>
                @foreach($item['images'] as $image)
                    <billede placering="{{ $i++ }}" url="{{ $image['url'] }}"></billede>
                @endforeach
            </billeder>
            {{-- Default language is DA --}}
            <beskrivelse>{{ to_CDATA($item['beskrivelse']['da'] ? $item['beskrivelse']['da'] : $item['beskrivelse']['da'] ) }}</beskrivelse>
            <beskrivelseDK>{{ to_CDATA($item['beskrivelse']['dk'] ? $item['beskrivelse']['dk'] : $item['beskrivelse']['da'] ) }}</beskrivelseDK>
            <beskrivelseUK>{{ to_CDATA($item['beskrivelse']['uk'] ? $item['beskrivelse']['uk'] : $item['beskrivelse']['da'] ) }}</beskrivelseUK>
            <beskrivelseDE>{{ to_CDATA($item['beskrivelse']['de'] ? $item['beskrivelse']['de'] : $item['beskrivelse']['da'] ) }}</beskrivelseDE>
            <beskrivelseSE>{{ to_CDATA($item['beskrivelse']['se'] ? $item['beskrivelse']['se'] : $item['beskrivelse']['da'] ) }}</beskrivelseSE>
        </emne>
        @endforeach
    @endif
</emner>
