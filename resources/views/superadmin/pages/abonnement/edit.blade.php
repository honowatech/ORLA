@extends('superadmin/layout/template')
@section('menu')
    @include('superadmin/menu/menu')
@endsection
@section('title')
{{"Editer l'abonnement ".$abonnement->titre}}
@endsection
@section('contenu')

<div class="content app-content">
    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>
            <div class="content-wrapper">
                <div class="content-header row">
                   <div class="content-header-left col-md-12 col-12 mb-2">
                        <div class="row breadcrumbs-top">
                            <div class="col-12">
                                <h2 class="content-header-title float-left mb-0">{{ __('Editer l\'abonnement') }} {{$abonnement->titre}}</h2>
                                <div class="breadcrumb-wrapper">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('SuperAdmin.home')}}">{{ __('Acceuil') }}</a>
                                        </li>
                                        <li class="breadcrumb-item">
                                            <a href="{{route('Sa-abonnement.index')}}">
                                                {{ __('Liste des Abonnements') }} 
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active">{{ __('Editer l\'abonnement') }} {{$abonnement->titre}}
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <div class="content-body">
            <section id="multiple-column-form">
                <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">{{ __('Formulaire') }}</h3>
                                </div>
                                <div class="card-body">
                                    <form class="form" id="formulaire" action="{{route('Sa-abonnement.update',$abonnement->id)}}" method="POST" onsubmit="ajax();return false;">
                                        @csrf
                                        @method('PATCH')
                                        <div class="row col-lg-8 mx-auto">
                                            <div class="col-12 col-md-6 mx-auto">
                                                <div class="form-group">
                                                        <label for="titre">{{ __('Libellé') }}</label>
                                                        <span class="text-danger cursor-pointer" title="{{ __('Obligatoire') }}">*</span>
                                                    <div class="form-group">
                                                        <div class="input-group input-group-merge @error('titre') is-invalid @enderror">
                                                            <div class="input-group-prepend ">
                                                                <span class="input-group-text"><i data-feather="at-sign"></i></span>
                                                            </div>
                                                            <input type="text" id="titre" class="form-control @error('titre') is-invalid @enderror " name="titre" placeholder="{{ __('Libellé') }}" value="{{ old('titre') == null ? $abonnement->titre : old('titre')  }}" required autofocus />
                                                        </div>
                                                        <small class="alert alert-danger" id="titre_error" hidden>{{ __('Entrer le Libellé de l\'abonnement') }}</small>
                                                        @error('titre')
                                                        <small class="alert alert-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mx-auto">
                                                <div class="form-group">
                                                    <label for="montant">{{ __('Montant') }}</label>
                                                    <span class="text-danger cursor-pointer" title="{{ __('Obligatoire') }}">*</span>
                                                    <div class="form-group">
                                                        <div class="input-group input-group-merge @error('montant') is-invalid @enderror">
                                                            <input type="text" id="montant" class="form-control @error('montant') is-invalid @enderror " name="montant2" placeholder="10,000" onkeyup="format_montant('montant')" value="{{ old('montant2') == null ? $abonnement->montant : old('montant')  }}" / required autofocus>
                                                            <div class="input-group-append ">
                                                                <span class="input-group-text">FCFA</span>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" id="montant2" name="montant" value="{{ old('montant') }}" autofocus />
                                                        <small class="alert alert-danger" id="montant_error" hidden>{{ __('Entrer un montant') }}</small>
                                                        @error('montant')
                                                        <small class="alert alert-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mx-auto">
                                                <div class="form-group text-center">
                                                        <label for="accumulateur">{{ __('Fréquence') }}</label>
                                                        <span class="text-danger cursor-pointer" title="{{ __('Obligatoire') }}">*</span>
                                                    <div class="form-group">
                                                        <div class="input-group w-50 bootstrap-touchspin mx-auto">
                                                            <input type="text" id="accumulateur" name="accumulateur" class="border touchspin-color form-control" value="{{ old('accumulateur')  == null ? $abonnement->accumulateur : old('accumulateur') }}" min="1"data-bts-button-down-class="btn btn-dark" data-bts-button-up-class="btn btn-dark" required>
                                                        </div>
                                                        <small class="alert alert-danger" id="accumulateur_error" hidden>{{ __('Entrer une Fréquence') }}</small>
                                                        @error('accumulateur')
                                                        <small class="alert alert-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mx-auto">
                                                <div class="form-group">
                                                    <label for="type_periode">{{ __('Type de Période') }}</label>
                                                    <span class="text-danger cursor-pointer" title="{{ __('Obligatoire') }}">*</span>
                                                    <div class="form-group">
                                                        <select class="select2 form-control" id="type_periode" name="type_periode" required>
                                                            <option value="">
                                                                {{ __('Choisir un Type de Période') }}
                                                            </option>
                                                            @foreach($types_periode as $key => $type_periode)
                                                                <option class="type_periode" 
                                                                    value="{{$key}}"
                                                                    {{$key == old('type_periode') ? 'selected' :  '' }}{{ $key == $abonnement->type_periode ? 'selected' : ''}}>
                                                                    {{$type_periode}}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <small class="alert alert-danger" id="type_periode_error" hidden>{{ __('Sélectionner la période') }}</small>
                                                        @error('type_periode')
                                                        <small class="alert alert-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mx-auto">
                                                <div class="form-group text-center">
                                                        <label for="periode_grace">{{ __('Période de grace (Jours)') }}</label>
                                                        <span class="text-danger cursor-pointer" title="{{ __('Obligatoire') }}">*</span>
                                                    <div class="form-group">
                                                        <div class="input-group w-50 bootstrap-touchspin mx-auto">
                                                            <input type="text" id="periode_grace" name="periode_grace" class="border touchspin-color form-control" value="{{ old('periode_grace') == null ? $abonnement->periode_grace : old('periode_grace')  }}" min="0"data-bts-button-down-class="btn btn-dark" data-bts-button-up-class="btn btn-dark" required>
                                                        </div>
                                                        <small class="alert alert-danger" id="periode_grace_error" hidden>{{ __('Entrer une Fréquence') }}</small>
                                                        @error('periode_grace')
                                                        <small class="alert alert-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mx-auto col-12">
                                            <div class="col-12 text-center mt-1">
                                                <h6>Limites de l'offre <small class="text-muted">(laisser vide pour illimité ; aucune limite pendant l'essai gratuit)</small></h6>
                                            </div>
                                            <div class="col-sm-3 col-6">
                                                <div class="form-group text-center">
                                                    <label for="max_coursiers">Livreurs</label>
                                                    <input type="number" min="1" id="max_coursiers" name="max_coursiers" class="form-control text-center" value="{{ old('max_coursiers', $abonnement->max_coursiers) }}" placeholder="Illimité">
                                                    @error('max_coursiers')
                                                    <small class="alert alert-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-3 col-6">
                                                <div class="form-group text-center">
                                                    <label for="max_vehicules">Véhicules</label>
                                                    <input type="number" min="1" id="max_vehicules" name="max_vehicules" class="form-control text-center" value="{{ old('max_vehicules', $abonnement->max_vehicules) }}" placeholder="Illimité">
                                                    @error('max_vehicules')
                                                    <small class="alert alert-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-3 col-6">
                                                <div class="form-group text-center">
                                                    <label for="max_agents">Agents</label>
                                                    <input type="number" min="1" id="max_agents" name="max_agents" class="form-control text-center" value="{{ old('max_agents', $abonnement->max_agents) }}" placeholder="Illimité">
                                                    @error('max_agents')
                                                    <small class="alert alert-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-3 col-6">
                                                <div class="form-group text-center">
                                                    <label for="max_commandes_mois">Commandes / mois</label>
                                                    <input type="number" min="1" id="max_commandes_mois" name="max_commandes_mois" class="form-control text-center" value="{{ old('max_commandes_mois', $abonnement->max_commandes_mois) }}" placeholder="Illimité">
                                                    @error('max_commandes_mois')
                                                    <small class="alert alert-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mx-auto col-12">
                                            <div class="d-none d-md-block text-center col-bg-5 col-lg-8 col-md-12 col-12 mx-auto">
                                                 <button type="reset" onclick="Sa_reset()" class="btn col-8 col-sm-7 col-lg-5  col-xl-3 col-md-4 btn-danger mt-1 mt-md-2 mr-md-4">
                                                    <i class="mr-1" data-feather='x'></i> {{ __('Effacer') }}
                                               </button>
                                                <button type="button" onclick="ajax()" class="btn col-8 col-sm-7 col-lg-5 col-xl-3 col-md-4 btn-success mt-1 mt-md-2">
                                                    <i class="mr-1" data-feather='check'></i> {{ __('Enregistrer') }}
                                                </button>
                                            </div>
                                            <div class="d-block d-md-none text-center col-bg-5 col-lg-8 col-md-12 col-12 mx-auto">
                                                <button type="button" onclick="ajax()" class="btn col-8 col-sm-7 col-lg-5  col-xl-3 col-md-4 btn-success mt-1 mt-md-2 mr-md-2">
                                                    <i class="mr-1" data-feather='check'></i> {{ __('Enregistrer') }}
                                                </button>
                                                <button type="reset" onclick="Sa_reset()" class="btn col-8 col-sm-7 col-lg-5 col-xl-3 col-md-4 btn-danger mt-1 mt-md-2">
                                                    <i class="mr-1" data-feather='x'></i> {{ __('Effacer') }}
                                                </button>
                                            </div>
                                        </div>
                                        <div>                                       
                                            <div class="modal fade" id="recap" tabindex="-1" aria-labelledby="descriptionTitle" aria-modal="true" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document" id="modifiated">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="descriptionTitle">{{ __('Boite de Confirmation') }}</h5>
                                                            <button type="button" class="bg-danger close m-0" data-dismiss="modal" aria-label="{{ __('Close') }}">
                                                                <span aria-hidden="true" class="text-white">×</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-11 mx-auto py-1" id="recapitulatif">
                                                                    {{ __('Le Récap s\'affichera ici !!!') }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer justify-content-center justify-content-md-apt-1">
                                                            <div class="d-none d-lg-block text-center col-12 mx-auto">
                                                                 <button class="btn col-8 col-sm-7 col-lg-5  col-xl-3 col-md-8 btn-danger mt-1 mt-lg-2 mr-lg-4" data-dismiss="modal" aria-label="{{ __('Close') }}">
                                                                    <i class="mr-1" data-feather='x'></i> {{ __('Annuler') }}
                                                               </button>
                                                                <button type="button" onclick="valider('formulaire')" data-toggle="modal" data-target="#setting" class="btn col-8 col-sm-7 col-lg-5 col-xl-3 col-md-8 btn-success mt-1 mt-lg-2">
                                                                    <i class="mr-1" data-feather='check'></i> {{ __('Confirmer') }}
                                                                </button>
                                                            </div>
                                                            <div class="d-block d-lg-none text-center col-12 mx-auto">
                                                                <button type="button" onclick="valider('formulaire')" data-toggle="modal" data-target="#setting" class="btn col-8 col-sm-7 col-lg-5  col-xl-3 col-md-8 btn-success mt-1 mt-lg-2 mr-lg-2mx-auto">
                                                                    <i class="mr-1" data-feather='check'></i> {{ __('Confirmer') }}
                                                                </button>
                                                                <button class="btn col-8 col-sm-7 col-lg-5 col-xl-3 col-md-8 btn-danger mt-1 mt-lg-2mx-auto" data-dismiss="modal" aria-label="{{ __('Close') }}">
                                                                    <i class="mr-1" data-feather='x'></i> {{ __('Anuller') }}
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>   
           </div>
       </div>
    </div>
@endsection

@section('javascript')
    <script type="text/javascript">
        document.querySelector('#abonnement-index').classList.add('active');
        function ajax(){
            recap = recapituler('modal','recap');
            if(!recap){
                recap_ajax('recapitulatif',datas,'{{route('Sa-abonnement.recap_edit')}}','POST')
            }  
        }
        function Sa_reset(){
            setTimeout(function(){
                format_montant('montant')
            },100)
        }
        $(window).on('load', function() {
            format_montant('montant')
        })
    </script>
@endsection