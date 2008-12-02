#include "menu.h"

int main(int argc, char *argv[])
{
    //Create Menu instance:
    Menu *box = new Menu(home);
    //Ending Beacon Cache:
    delete box;
    //system("PAUSE");
    return EXIT_SUCCESS;
}
