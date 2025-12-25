<div id="addItemMapping" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map item to Lasbilbasen Kategori</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputClient">Client</label>
                                <input name="client_name" type="text" class="form-control" id="inputClient" value="" disabled>
                            </div>
                            <div class="col-sm-6">
                                <label for="inputItemID">Item ID</label>
                                <input name="item_id" type="text" class="form-control" id="inputItemID" value="" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputMake">Maerke</label>
                                <input name="make" type="text" class="form-control" id="inputMake" value="" readonly>
                            </div>
                            <div class="col-sm-6">
                                <label for="inputModel">Model</label>
                                <input name="model" type="text" class="form-control" id="inputModel" value="" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputOrigEmnetype">Original Category</label>
                                <input name="origEmnetype" type="text" class="form-control" id="inputOrigEmnetype" value="" disabled>
                            </div>
                            <div class="col-sm-6">
                                <label for="inputKategori">Map to Lasbilbasen kategori</label>
                                <select name="kategori" class="custom-select col" id="inputKategori">
                                    <option value="" selected>Select kategori...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->kategori }}">{{ $cat->kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputOpbygning">Opbygning</label>
                                <input name="opbygning" type="text" class="form-control" id="inputOpbygning" value="" disabled>
                            </div>
                            <div class="col-sm-6">
                                <label for="inputOpbygning">Map to Lasbilbasen opbygning</label>
                                <select name="opbygning" class="custom-select col">
                                    <option value="" selected>Select opbygning...</option>
                                    @foreach($sub_cat as $sub)
                                        <option value="{{ $sub->opbygning }}">{{ $sub->opbygning }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Map Item' id='btn_mapItem'>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
