
#include <stdio.h>

int main() {
    float prixHT, tauxTVA, montantTVA, prixTTC;

    printf("Entrez le prix hors taxe et le taux de TVA:");
    scanf("%f %f",&prixHT,&tauxTVA);

    montantTVA=prixHT*(tauxTVA/100);
    prixTTC=prixHT+montantTVA;

    printf("Montant TVA :%f , prix toute taxe comprise %f \n",montantTVA,prixTTC );


    return 0;
}
