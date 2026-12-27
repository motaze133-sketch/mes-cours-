#include <stdio.h>

int main() {
    int a, b, somme;
    float moyenne;

    printf("Entrez deux nombres entiers:");
    scanf("%d %d", &a, &b);

    somme = a+b;
    moyenne= somme/2;

    printf("somme: %d , moyenne:%f \n",somme,moyenne);

    return 0;
}
