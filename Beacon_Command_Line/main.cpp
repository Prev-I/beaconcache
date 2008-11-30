#include "main.h"
bool setup;
int main(int argc, char *argv[])
{
    welcome();
    setup = false;
    while (true)
    {
          lookup_command();
    }
    system("PAUSE");
    return 0;
}
