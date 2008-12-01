#include "menu.h"

int main(int argc, char *argv[])
{
    Menu *box = new Menu;
    box->level = home;
    box->Welcome(box);
    delete box;
    system("PAUSE");
    return EXIT_SUCCESS;
}
