{{-- Détail des sièges et des tarifs (étapes Vérification et Confirmation). Attend $siegesTexte et $prix (Tarif_DAO::calculer). --}}
<dl class="flex flex-col rounded-[18px] bg-white px-4">
  <div class="flex justify-between gap-4 border-b border-black/10 py-3"><dt>Sièges</dt><dd class="text-right font-semibold">{{ $siegesTexte }}</dd></div>
  <div class="flex justify-between gap-4 border-b border-black/10 py-3"><dt>{{ $prix['nbPlein'] }} × plein tarif</dt><dd>{{ \App\Models\Tarif::euros($prix['sousTotalPlein']) }}</dd></div>
  <div class="flex justify-between gap-4 border-b border-black/10 py-3"><dt>{{ $prix['nbReduit'] }} × tarif réduit</dt><dd>{{ \App\Models\Tarif::euros($prix['sousTotalReduit']) }}</dd></div>
  <div class="flex justify-between gap-4 py-3 font-semibold"><dt>Total</dt><dd>{{ \App\Models\Tarif::euros($prix['total']) }}</dd></div>
</dl>
