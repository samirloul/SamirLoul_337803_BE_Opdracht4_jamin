<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllergeenController extends Controller
{
    public function index(Request $request)
    {
        $allergeenId = (int) $request->query('allergeen_id', 0);

        // dropdown
        $allergenen = DB::table('allergeen')
            ->select('Id', 'Naam')
            ->where('IsActief', 1)
            ->orderBy('Naam')
            ->get();

        // basis query: alleen producten die allergenen hebben (via koppeltabel)
        $query = DB::table('product_per_allergeen as ppa')
            ->join('product as p', 'p.Id', '=', 'ppa.ProductId')
            ->join('allergeen as a', 'a.Id', '=', 'ppa.AllergeenId')
            ->leftJoin('magazijn as m', 'm.ProductId', '=', 'p.Id')
            ->select(
                'p.Id as ProductId',
                'p.Naam as ProductNaam',
                'a.Id as AllergeenId',
                'a.Naam as AllergeenNaam',
                'a.Omschrijving',
                'm.AantalAanwezig'
            )
            ->where('p.IsActief', 1)
            ->where('ppa.IsActief', 1)
            ->where('a.IsActief', 1);

        if ($allergeenId > 0) {
            $query->where('a.Id', $allergeenId);
        }

        $rows = $query
            ->orderBy('p.Naam', 'asc')      // A-Z productnaam
            ->paginate(4)                   // max 4 per pagina
            ->withQueryString();

        return view('allergenen.index', compact('allergenen', 'rows', 'allergeenId'));
    }

    public function leverancier(int $productId)
    {
        // Neem leverancier met nieuwste levering (meest logisch voor “info”)
        $leverancier = DB::table('product_per_leverancier as ppl')
            ->join('leverancier as l', 'l.Id', '=', 'ppl.LeverancierId')
            ->leftJoin('contact as c', 'c.Id', '=', 'l.ContactId')
            ->where('ppl.ProductId', $productId)
            ->orderBy('ppl.DatumLevering', 'desc')
            ->select(
                'l.Naam as LeverancierNaam',
                'l.ContactPersoon',
                'l.Mobiel',
                'c.Straat',
                'c.Huisnummer',
                'c.Postcode',
                'c.Stad'
            )
            ->first();

        $geenAdres = false;
        if ($leverancier) {
            $geenAdres = empty($leverancier->Straat) || empty($leverancier->Huisnummer) || empty($leverancier->Stad);
        }

        return view('leverancier.show', compact('leverancier', 'geenAdres'));
    }
}