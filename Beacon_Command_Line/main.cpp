#include "main.h"
int main(int argc, char *argv[])
{
    string captured;
    bool exit = false;
    welcome();
    while (!exit) {
          exit = check_phrase(capture(captured));
    }
    system("PAUSE");
    return 0;
}


