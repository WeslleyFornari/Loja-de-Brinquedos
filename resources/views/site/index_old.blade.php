@foreach(itens($pedido->id) as $item)
                                <div class="horarios-express">
                                    <strong>{{$item->produto->nome}}</strong>
                                    @if ($item->tipo_locacao == 'aluguel')
                                        @if ($entregaData != $item->entrega->data_entrega || $devolucaoData != $item->entrega->data_devolucao)
                                        <div class="row mt-2">
                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Recebimento</h6>
                                                <h6>Data:{{ \Carbon\Carbon::parse($item->entrega->data_entrega)->format('d/m/Y') }}</h6>
                                                <h6>Hora:</h6>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="09-11" value="09-11">
                                                            <span></span>
                                                        </div>
                                                        <label for="">09:00 às 11:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="11-13" value="11-13">
                                                            <span></span>
                                                        </div>
                                                        <label for="">11:00 às 13:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="13-15" value="13-15">
                                                            <span></span>
                                                        </div>
                                                        <label for="">13:00 às 15:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="15-17" value="15-17">
                                                            <span></span>
                                                        </div>
                                                        <label for="">15:00 às 17:00</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Devolução</h6>
                                                <h6>Data:{{ \Carbon\Carbon::parse($item->entrega->data_devolucao)->format('d/m/Y') }}</h6>
                                                <h6>Hora</h6>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_devolucao][{{$cont_itens}}]" id="09-11" value="09-11">
                                                            <span></span>
                                                        </div>
                                                        <label for="">09:00 às 11:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_devolucao][{{$cont_itens}}]" id="11-13" value="11-13">
                                                            <span></span>
                                                        </div>
                                                        <label for="">11:00 às 13:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_devolucao][{{$cont_itens}}]" id="13-15" value="13-15">
                                                            <span></span>
                                                        </div>
                                                        <label for="">13:00 às 15:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_devolucao][{{$cont_itens}}]" id="15-17" value="15-17">
                                                            <span></span>
                                                        </div>
                                                        <label for="">15:00 às 17:00</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $cont_itens++;
                                        @endphp
                                        @endif
                                    @else
                                        <div class="row mt-2">
                                            <div class="col-sm-6 col-12 mb-3">
                                                <h6>Data da Entrega</h6>
                                                <div class="col-10">
                                                    <div class="single-input">
                                                        <input type="date" name="entrega_retirada[data_entrega][{{$cont_itens}}]" id="data_inicio" class="form-control flatPicker" placeholder="00/00/0000">
                                                        <i class="icon-calendar"></i>
                                                        <input type="hidden" name="data_devolucao" id="data_devolucao">
                                                    </div>
                                                </div>
                                                <h6 class="mt-2">Hora:</h6>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="09-11" value="09-11">
                                                            <span></span>
                                                        </div>
                                                        <label for="">09:00 às 11:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="11-13" value="11-13">
                                                            <span></span>
                                                        </div>
                                                        <label for="">11:00 às 13:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="13-15" value="13-15">
                                                            <span></span>
                                                        </div>
                                                        <label for="">13:00 às 15:00</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col d-flex gap-2">
                                                        <div class="radio-custom">
                                                            <input type="radio" name="entrega_retirada[horario_entrega][{{$cont_itens}}]" id="15-17" value="15-17">
                                                            <span></span>
                                                        </div>
                                                        <label for="">15:00 às 17:00</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $cont_itens++;
                                        @endphp
                                    @endif
                                </div>
                                @php
                                    $entregaData = $item->entrega->data_entrega;
                                    $devolucaoData = $item->entrega->data_devolucao; 
                                @endphp
                            @endforeach