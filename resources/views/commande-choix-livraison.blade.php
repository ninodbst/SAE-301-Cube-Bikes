<div style="display: flex; gap: 40px; justify-content: center; margin-top: 50px; font-family: sans-serif;">
    
    <div style="border: 1px solid #ddd; padding: 30px; border-radius: 8px; text-align: center; width: 320px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); background: #fff;">
        <h2 style="color: #333; font-size: 1.5rem; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">Livraison à domicile</h2>
        <p style="color: #666; font-size: 0.95rem; line-height: 1.4; margin-bottom: 25px;">Recevez votre commande directement chez vous.</p>
        
        <a href="{{ route('commande.livraisonDomicile') }}" 
           style="display: inline-block; background: #e31010; color: white; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; transition: background 0.3s ease;">
           CHOISIR CE MODE
        </a>
    </div>

    <div style="border: 1px solid #ddd; padding: 30px; border-radius: 8px; text-align: center; width: 320px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); background: #fff;">
        <h2 style="color: #333; font-size: 1.5rem; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 1px;">Retrait en magasin</h2>
        <p style="color: #666; font-size: 0.95rem; line-height: 1.4; margin-bottom: 25px;">Gratuit : Récupérez votre commande chez l'un de nos revendeurs.</p>
        
        <a href="{{ route('commande.livraisonRevendeur') }}" 
           style="display: inline-block; background: #e31010; color: white; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold; transition: background 0.3s ease;">
           CHOISIR CE MODE
        </a>
    </div>

</div>