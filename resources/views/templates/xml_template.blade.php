{!! '<'.'?xml version="1.0"?>' !!}
<emner>
    @if(!$items->isEmpty())
        @foreach($items as $item)
        @php
            $i = 1;
        @endphp
        <emne>
            <emneid>{{ $item->emneid }}</emneid>
            <emnetype>{{ $item->emnetype }}</emnetype>
            <tachinescategory>{{ $item->tachinescategory }}</tachinescategory>
            <categories>
                @if(!empty($item->categories))
                    @foreach($item->categories as $key => $category)
                        @if($key == 0)
                            <primary>
                                {{$category}}
                            </primary>
                        @elseif($key == 1)
                            <secondary>
                                {{$category}}
                            </secondary>
                        @else
                            <sublevel>
                                {{$category}}
                            </sublevel>
                        @endif
                    @endforeach
                @endif
            </categories>
            <maerke>{{ $item->maerke }}</maerke>
            <model>{{ $item->model }}</model>
            <note>{{ $item->note }}</note>
            <opbygning>{{ $item->opbygning }}</opbygning>
            <aksel>{{ $item->aksel }}</aksel>
            <stand>{{ $item->stand }}</stand>
            <aargang>{{ $item->aargang }}</aargang>
            <regdato>{{ $item->regdato }}</regdato>
            <regnr>{{ $item->regnr }}</regnr>
            <synet/>
            <stelnr>{{ $item->stelnr }}</stelnr>
            <refnr>{{ $item->refnr }}</refnr>
            <pris>{{ $item->pris }}</pris>
            <weight>{{ $item->weight }}</weight>
            <km>{{ $item->km }}</km>
            <hours>{{ $item->hours }}</hours>
            <deeplink>{{ $item->deeplink }}</deeplink>
            <datoCreate>{{ $item->datoCreate }}</datoCreate>
            <datoLastEdit>{{ $item->datoLastEdit }}</datoLastEdit>
            <saelger
                @if($item->saelger['navn']) navn="{{ $item->saelger['navn'] }}" @endif
                @if($item->saelger['email']) email="{{ $item->saelger['email'] }}" @endif>
            </saelger>
            <detaljer>
                @if(!empty($item->detaljer))
                    @foreach($item->detaljer as $key1 => $detaljer)
                        <kategori navn="{{ $key1 }}">
                            @foreach($detaljer as $key2 => $d)
                                <detalje navn="{{ $key2 }}" value="{{ $d }}"></detalje>
                            @endforeach
                        </kategori>
                    @endforeach
                @endif
            </detaljer>
            <billeder>
                @if(is_array($item->images) || is_object($item->images))
                    @foreach($item->images as $image)
                        <billede placering="{{ $i++ }}" url="{{ $image }}"></billede>
                    @endforeach
                @endif
            </billeder>
            <beskrivelse>{{ to_CDATA($item->beskrivelse) }}</beskrivelse>
            <beskrivelseDK>{{ to_CDATA($item->beskrivelse) }}</beskrivelseDK>
            <beskrivelseUK>{{ to_CDATA($item->beskrivelse) }}</beskrivelseUK>
            <beskrivelseDE>{{ to_CDATA($item->beskrivelse) }}</beskrivelseDE>
            <beskrivelseSE>{{ to_CDATA($item->beskrivelse) }}</beskrivelseSE>
        </emne>
        @endforeach
    @endif
</emner>
